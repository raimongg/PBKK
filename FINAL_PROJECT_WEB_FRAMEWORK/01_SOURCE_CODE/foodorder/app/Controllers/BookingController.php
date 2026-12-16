<?php

namespace App\Controllers;

use App\Libraries\MidtransService;
use App\Models\ReservationModel;
use App\Models\UserModel;

class BookingController extends BaseController
{
    public const TIME_SLOTS = [
        '10:00', '11:00', '12:00', '13:00', '14:00',
        '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00',
    ];

    public const AREAS = [
        'indoor'   => ['label' => 'Indoor AC', 'capacity' => 'Hingga 8 orang per meja', 'min_dp' => 50000, 'desc' => 'Ruang ber-AC nyaman untuk makan keluarga dan santai.'],
        'outdoor'  => ['label' => 'Outdoor Taman', 'capacity' => 'Hingga 10 orang per meja', 'min_dp' => 50000, 'desc' => 'Suasana terbuka dengan udara segar dan pencahayaan hangat.'],
        'vip_room' => ['label' => 'VIP Private Room', 'capacity' => '6 - 20 orang (Ruang Privat)', 'min_dp' => 150000, 'desc' => 'Ruang tertutup untuk rapat, arisan, atau perayaan khusus.'],
    ];

    public function index(): string
    {
        $userId       = session()->get('isLoggedIn') ? (int) session()->get('user_id') : null;
        $user         = $userId ? (new UserModel())->find($userId) : null;
        $myBookings   = [];

        $resModel   = new ReservationModel();
        $myBookings = [];

        if ($userId) {
            $myBookings = $resModel
                ->where('user_id', $userId)
                ->orderBy('created_at', 'DESC')
                ->findAll();
        } else {
            $guestIds = session()->get('guest_booking_ids');
            if (is_array($guestIds) && ! empty($guestIds)) {
                $myBookings = $resModel
                    ->whereIn('id', array_map('intval', $guestIds))
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
            }
        }

        $payBookingId  = (int) (session()->getFlashdata('pay_booking_id') ?: 0);
        $activeBooking = null;
        if ($payBookingId > 0) {
            foreach ($myBookings as $bk) {
                if ((int) $bk['id'] === $payBookingId) {
                    $activeBooking = $bk;
                    break;
                }
            }
        } elseif ($code = trim((string) $this->request->getGet('code'))) {
            foreach ($myBookings as $bk) {
                if (($bk['kode_booking'] ?? '') === $code) {
                    $activeBooking = $bk;
                    break;
                }
            }
        }

        $midtrans = new MidtransService();

        return view('front/booking', [
            'title'              => 'Booking Tempat - ManganRek (FOODORDER)',
            'user'               => $user,
            'areas'              => self::AREAS,
            'timeSlots'          => self::TIME_SLOTS,
            'myBookings'         => $myBookings,
            'activeBooking'      => $activeBooking,
            'autoPayBookingId'   => $payBookingId,
            'midtransConfigured' => $midtrans->isConfigured(),
            'paymentDemoMode'    => $midtrans->getConfig()->isDemoMode(),
            'midtransClientKey'  => $midtrans->getConfig()->clientKey,
            'midtransSnapJsUrl'  => $midtrans->getConfig()->getSnapJsUrl(),
            'midtransSandbox'    => ! $midtrans->getConfig()->isProduction,
            'minDate'            => date('Y-m-d'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_pemesan' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => ['required' => 'Nama pemesan wajib diisi.'],
            ],
            'no_hp' => [
                'rules'  => 'required|min_length[9]|max_length[20]',
                'errors' => ['required' => 'Nomor HP / WhatsApp wajib diisi.'],
            ],
            'email' => 'permit_empty|valid_email|max_length[120]',
            'tanggal_booking' => [
                'rules'  => 'required|valid_date[Y-m-d]',
                'errors' => ['required' => 'Tanggal booking wajib dipilih.'],
            ],
            'jam_booking' => [
                'rules'  => 'required|in_list[' . implode(',', self::TIME_SLOTS) . ']',
                'errors' => ['required' => 'Jam kedatangan wajib dipilih.'],
            ],
            'jumlah_tamu' => [
                'rules'  => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[20]',
                'errors' => [
                    'required'              => 'Jumlah tamu wajib diisi.',
                    'less_than_equal_to'    => 'Maksimal 20 tamu per reservasi online.',
                ],
            ],
            'area_tempat' => [
                'rules'  => 'required|in_list[indoor,outdoor,vip_room]',
                'errors' => ['required' => 'Area tempat duduk wajib dipilih.'],
            ],
            'dp_nominal' => [
                'rules'  => 'required|numeric|greater_than_equal_to[25000]',
                'errors' => [
                    'required'              => 'Nominal DP yang disepakati wajib diisi.',
                    'greater_than_equal_to' => 'Minimal DP booking adalah Rp 25.000.',
                ],
            ],
            'metode_dp' => [
                'rules'  => 'required|in_list[qris,transfer,ewallet]',
                'errors' => ['required' => 'Metode pembayaran DP wajib dipilih.'],
            ],
            'catatan' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggal = (string) $this->request->getPost('tanggal_booking');
        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal booking tidak boleh di masa lalu.');
        }

        $area  = (string) $this->request->getPost('area_tempat');
        $dp    = (float) $this->request->getPost('dp_nominal');
        $minDp = self::AREAS[$area]['min_dp'] ?? 50000;
        if ($dp < $minDp) {
            return redirect()->back()->withInput()->with('error', 'Minimal DP untuk area ' . self::AREAS[$area]['label'] . ' adalah ' . format_rupiah($minDp) . '.');
        }

        $model       = new ReservationModel();
        $kodeBooking = $model->generateBookingCode();
        $userId      = session()->get('isLoggedIn') ? (int) session()->get('user_id') : null;

        $metodeDp  = (string) $this->request->getPost('metode_dp');
        $bookingId = (int) $model->insert([
            'kode_booking'    => $kodeBooking,
            'user_id'         => $userId,
            'handled_by'      => null,
            'nama_pemesan'    => trim((string) $this->request->getPost('nama_pemesan')),
            'no_hp'           => trim((string) $this->request->getPost('no_hp')),
            'email'           => trim((string) $this->request->getPost('email')) ?: null,
            'tanggal_booking' => $tanggal,
            'jam_booking'     => (string) $this->request->getPost('jam_booking'),
            'jumlah_tamu'     => (int) $this->request->getPost('jumlah_tamu'),
            'area_tempat'     => $area,
            'dp_nominal'      => $dp,
            'metode_dp'       => $metodeDp,
            'status_dp'       => 'belum_bayar',
            'nomor_meja'      => null,
            'status_booking'  => 'menunggu',
            'catatan'         => trim((string) $this->request->getPost('catatan')) ?: null,
        ]);

        // Simpan ID booking di sesi agar guest (tanpa login) juga dapat membayar & mengecek status DP-nya
        $guestIds = session()->get('guest_booking_ids');
        if (! is_array($guestIds)) {
            $guestIds = [];
        }
        $guestIds[] = $bookingId;
        session()->set('guest_booking_ids', array_values(array_unique($guestIds)));

        $midtrans = new MidtransService();
        if ($midtrans->isConfigured() && ENVIRONMENT !== 'testing' && MidtransService::isOnlineMethod($metodeDp)) {
            try {
                $bookingRow      = $model->find($bookingId);
                $midtransOrderId = MidtransService::generateMidtransOrderId($kodeBooking, false);
                $payload         = $midtrans->buildReservationPayload($bookingRow, $midtransOrderId);
                $snap            = $midtrans->createSnapTransaction($payload, $metodeDp);

                if ($snap['ok']) {
                    $model->update($bookingId, [
                        'midtrans_order_id'     => $midtransOrderId,
                        'snap_token'            => $snap['token'],
                        'payment_url'           => $snap['redirect_url'],
                        'payment_status_detail' => 'pending',
                    ]);
                }
            } catch (\Throwable $e) {
                log_message('error', 'Auto-create Midtrans Snap on booking failed: {msg}', ['msg' => $e->getMessage()]);
            }
        }

        return redirect()->to('/booking')
            ->with('pay_booking_id', $bookingId)
            ->with('success', 'Booking tempat berhasil dibuat dengan kode ' . $kodeBooking . ' (DP ' . format_rupiah($dp) . ' via ' . payment_method_label($metodeDp) . '). Silakan selesaikan pembayaran DP Anda.');
    }

    public function cancel(int $id)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login untuk membatalkan booking.');
        }

        $userId = (int) session()->get('user_id');
        $model  = new ReservationModel();
        $row    = $model->where('id', $id)->where('user_id', $userId)->first();

        if (! $row) {
            return redirect()->to('/booking')->with('error', 'Data booking tidak ditemukan.');
        }

        if ($row['status_booking'] !== 'menunggu') {
            return redirect()->to('/booking')->with('error', 'Booking yang sudah dikonfirmasi hanya dapat diubah melalui kasir.');
        }

        $model->update($id, ['status_booking' => 'dibatalkan']);
        return redirect()->to('/booking')->with('success', 'Booking ' . $row['kode_booking'] . ' berhasil dibatalkan.');
    }
}
