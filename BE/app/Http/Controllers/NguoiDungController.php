<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemMoiNguoiDungRequest;
use App\Http\Requests\UpdateNguoiDungRequest;
use App\Http\Requests\DangKyRequest;
use App\Http\Requests\DangNhapRequest;
use App\Jobs\sendMailJob;
use App\Models\NguoiDung;
use App\Models\Admin;
use App\Models\HoSoDoiTac;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class NguoiDungController extends Controller
{
    /**
     * Lấy danh sách toàn bộ người dùng (kèm thống kê chi tiêu xếp hạng thành viên)
     */
    public function getData()
    {
        $datTourStats = DB::table('dat_tours')
            ->select(
                'ma_nguoi_dung',
                DB::raw('COALESCE(SUM(thanh_tien), 0) as tong_chi_tieu'),
                DB::raw('COUNT(ma_dat_tour) as so_don_dat')
            )
            ->where(function ($q) {
                $q->whereNull('ngay_huy')
                  ->where('trang_thai', '<>', 'da_huy');
            })
            ->groupBy('ma_nguoi_dung');

        $data = NguoiDung::leftJoinSub($datTourStats, 'stats', function ($join) {
                $join->on('nguoi_dungs.ma_nguoi_dung', '=', 'stats.ma_nguoi_dung');
            })
            ->select(
                'nguoi_dungs.ma_nguoi_dung as id',
                'nguoi_dungs.ma_nguoi_dung',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.ho_va_ten as ho_ten',
                'nguoi_dungs.email',
                'nguoi_dungs.so_dien_thoai',
                'nguoi_dungs.dia_chi',
                'nguoi_dungs.ngay_sinh',
                'nguoi_dungs.anh_dai_dien',
                'nguoi_dungs.is_kich_hoat',
                'nguoi_dungs.is_kich_hoat as is_xac_thuc',
                'nguoi_dungs.trang_thai',
                'nguoi_dungs.created_at',
                'nguoi_dungs.updated_at',
                DB::raw('COALESCE(stats.tong_chi_tieu, 0) as tong_chi_tieu'),
                DB::raw('COALESCE(stats.so_don_dat, 0) as so_don_dat')
            )
            ->orderBy('nguoi_dungs.ma_nguoi_dung', 'desc')
            ->get();

        $data->transform(function ($item) {
            $spent = (float) $item->tong_chi_tieu;
            $item->tong_chi_tieu = $spent;
            $item->so_don_dat = (int) $item->so_don_dat;

            // Xếp hạng thành viên dựa trên tổng chi tiêu tích lũy thực tế
            if ($spent >= 30000000) {
                $item->hang_thanh_vien = 'diamond';
                $item->ten_hang = 'Kim Cương';
                $item->icon_hang = 'bx bxs-diamond';
                $item->color_hang = '#6D28D9';
                $item->bg_hang = '#EDE9FE';
                $item->border_hang = '#DDD6FE';
                $item->mo_ta_hang = 'Chi tiêu ≥ 30.000.000đ';
            } elseif ($spent >= 10000000) {
                $item->hang_thanh_vien = 'gold';
                $item->ten_hang = 'Vàng';
                $item->icon_hang = 'bx bxs-crown';
                $item->color_hang = '#B45309';
                $item->bg_hang = '#FEF3C7';
                $item->border_hang = '#FDE68A';
                $item->mo_ta_hang = 'Chi tiêu 10.000.000đ - 30.000.000đ';
            } elseif ($spent >= 2000000) {
                $item->hang_thanh_vien = 'silver';
                $item->ten_hang = 'Bạc';
                $item->icon_hang = 'bx bxs-medal';
                $item->color_hang = '#475569';
                $item->bg_hang = '#F1F5F9';
                $item->border_hang = '#CBD5E1';
                $item->mo_ta_hang = 'Chi tiêu 2.000.000đ - 10.000.000đ';
            } else {
                $item->hang_thanh_vien = 'bronze';
                $item->ten_hang = 'Đồng';
                $item->icon_hang = 'bx bx-award';
                $item->color_hang = '#C2410C';
                $item->bg_hang = '#FFEDD5';
                $item->border_hang = '#FED7AA';
                $item->mo_ta_hang = 'Chi tiêu dưới 2.000.000đ';
            }

            return $item;
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy dữ liệu người dùng thành công',
            'data'    => $data
        ]);
    }

    /**
     * Lấy danh sách người dùng đang hoạt động (dùng cho Select box)
     */
    public function getSelect()
    {
        $data = NguoiDung::select(
                'ma_nguoi_dung as id',
                'ma_nguoi_dung',
                'ho_va_ten',
                'email'
            )
            ->where('trang_thai', 1)
            ->orderBy('ho_va_ten', 'asc')
            ->get();

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách người dùng thành công',
            'data'    => $data
        ]);
    }

    /**
     * Thêm mới người dùng từ trang quản trị
     */
    public function create(ThemMoiNguoiDungRequest $request)
    {
        $hoTen = $request->ho_va_ten ?? $request->ho_ten;
        $user = NguoiDung::create([
            'ho_va_ten'     => $hoTen,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
            'mat_khau'      => Hash::make($request->mat_khau),
            'anh_dai_dien'  => $request->anh_dai_dien,
            'trang_thai'    => $request->filled('trang_thai') ? (int)$request->trang_thai : 1,
            'is_kich_hoat'  => $request->filled('is_kich_hoat') ? (int)$request->is_kich_hoat : ($request->filled('is_xac_thuc') ? (int)$request->is_xac_thuc : 1),
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo người dùng thành công',
            'data'    => $user
        ], 200);
    }

    public function store(ThemMoiNguoiDungRequest $request)
    {
        return $this->create($request);
    }

    /**
     * Cập nhật thông tin người dùng
     */
    public function capNhat(UpdateNguoiDungRequest $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $user = NguoiDung::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Người dùng không tồn tại!',
            ], 200);
        }

        $hoTen = $request->ho_va_ten ?? $request->ho_ten;
        $updateData = [
            'ho_va_ten'     => $hoTen,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'ngay_sinh'     => $request->ngay_sinh,
        ];

        if ($request->has('trang_thai')) {
            $updateData['trang_thai'] = (int)$request->trang_thai;
        }

        if ($request->has('is_kich_hoat')) {
            $updateData['is_kich_hoat'] = (int)$request->is_kich_hoat;
        } elseif ($request->has('is_xac_thuc')) {
            $updateData['is_kich_hoat'] = (int)$request->is_xac_thuc;
        }

        if ($request->hasFile('anh_dai_dien')) {
            $file = $request->file('anh_dai_dien');
            $uploadDir = public_path('uploads/avatars');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $fileName = 'avatar_' . $user->ma_nguoi_dung . '_' . time() . '_' . Str::random(6) . '.' . $ext;
            $file->move($uploadDir, $fileName);

            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            $updateData['anh_dai_dien'] = $request->getSchemeAndHttpHost() . '/uploads/avatars/' . $fileName;
        } elseif ($request->boolean('xoa_anh_dai_dien')) {
            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            $updateData['anh_dai_dien'] = null;
        } elseif ($request->filled('anh_dai_dien')) {
            $anhMoi = trim((string) $request->anh_dai_dien);
            if ($anhMoi !== $user->anh_dai_dien) {
                $this->xoaAnhDaiDienCu($user->anh_dai_dien);
            }
            $updateData['anh_dai_dien'] = $anhMoi;
        }

        if ($request->filled('mat_khau')) {
            $updateData['mat_khau'] = Hash::make($request->mat_khau);
        }

        $user->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật người dùng thành công',
            'data'    => $user->fresh(),
        ], 200);
    }

    /**
     * Xóa tệp ảnh đại diện cục bộ cũ trong public/uploads/avatars nếu tồn tại
     */
    private function xoaAnhDaiDienCu(?string $duongDanAnh): void
    {
        if (!$duongDanAnh) {
            return;
        }

        $path = parse_url($duongDanAnh, PHP_URL_PATH) ?: $duongDanAnh;
        $prefix = '/uploads/avatars/';
        if (!str_contains($path, $prefix)) {
            return;
        }

        $tenTep = basename($path);
        if (!$tenTep) {
            return;
        }

        $duongDanThucTe = public_path('uploads/avatars' . DIRECTORY_SEPARATOR . $tenTep);
        if (is_file($duongDanThucTe)) {
            @unlink($duongDanThucTe);
        }
    }

    public function update(UpdateNguoiDungRequest $request)
    {
        return $this->capNhat($request);
    }

    /**
     * Xóa vĩnh viễn người dùng khỏi cơ sở dữ liệu (Hard Delete)
     */
    public function destroy(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $user = NguoiDung::withTrashed()->find($id);

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Người dùng không tồn tại hoặc đã bị xóa!',
            ], 200);
        }

        // Xóa token đăng nhập liên quan nếu có
        try {
            $user->tokens()->delete();
        } catch (\Throwable $e) {
            // Bỏ qua nếu bảng token không có
        }

        // Xóa tệp ảnh đại diện vật lý trên ổ đĩa
        if ($user->anh_dai_dien) {
            $this->xoaAnhDaiDienCu($user->anh_dai_dien);
        }

        // Xóa vĩnh viễn khỏi database (biến mất hoàn toàn trong Navicat)
        $user->forceDelete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa vĩnh viễn người dùng thành công!'
        ], 200);
    }

    /**
     * Bật / tắt trạng thái hoạt động của người dùng (1 <-> 0)
     */
    public function doiTrangThai(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $nguoiDung = NguoiDung::find($id);

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy người dùng!',
            ], 200);
        }

        $currentStatus = ((int) $nguoiDung->trang_thai === 1) ? 1 : 0;
        $nguoiDung->trang_thai = $currentStatus === 1 ? 0 : 1;
        $nguoiDung->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi trạng thái thành công'
        ], 200);
    }

    public function changeStatus(Request $request)
    {
        return $this->doiTrangThai($request);
    }

    // ─── ĐĂNG KÝ ─────────────────────────────────────────────────
    public function dangKy(DangKyRequest $request)
    {
        $data = $request->validated();
        $email = trim($data['email']);

        // Kiểm tra xem email đã tồn tại trong bảng nguoi_dungs hay chưa
        $nguoiDungTonTai = NguoiDung::where('email', $email)->first();
        if ($nguoiDungTonTai) {
            return response()->json([
                'status'  => 0,
                'message' => 'Địa chỉ email này đã tồn tại trong bảng người dùng! Vui lòng sử dụng email khác hoặc đăng nhập.',
            ], 200);
        }

        $otp  = (string) random_int(10000000, 99999999);

        $data['mat_khau']     = bcrypt($data['mat_khau']);
        $data['is_kich_hoat'] = 0;       // Chưa kích hoạt
        $data['trang_thai']   = 1;        // Tài khoản hoạt động (1)
        $data['ma_xac_thuc']  = $otp;    // Mã xác thực 8 chữ số
        unset($data['xac_nhan_mk']);     // Bỏ trường này, không có trong DB

        $nguoiDung = NguoiDung::create($data);

        $dataMail = [
            'ho_va_ten'   => $nguoiDung->ho_va_ten,
            'ma_xac_thuc' => $nguoiDung->ma_xac_thuc,
        ];

        try {
            sendMailJob::dispatch(
                $nguoiDung->email,
                "[Đà Nẵng Smart Travel] Mã Xác Thực Kích Hoạt Tài Khoản: {$otp}",
                'mail.xac_thuc_tai_khoan',
                $dataMail
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi dispatch mail xác thực: ' . $e->getMessage());
        }

        // Tuyệt đối KHÔNG trả về mã OTP trong response JSON.
        // Người dùng bắt buộc phải mở Gmail trên thiết bị của họ để lấy mã xác thực 8 số.
        return response()->json([
            'status'  => 1,
            'message' => 'Đăng ký tài khoản thành công! Mã xác thực 8 chữ số đã được gửi đến email của bạn. Vui lòng kiểm tra hộp thư để kích hoạt tài khoản.',
            'email'   => $nguoiDung->email,
        ], 200);
    }

    // ─── XÁC THỰC ────────────────────────────────────────────────
    public function xacThuc(Request $request)
    {
        $ma = trim($request->input('ma_xac_thuc') ?? $request->input('otp') ?? '');
        $email = trim($request->input('email') ?? '');

        if (!$ma) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã xác thực gồm 8 chữ số từ email.',
            ]);
        }

        $query = NguoiDung::where('ma_xac_thuc', $ma);
        if ($email) {
            $query->where('email', $email);
        }
        $nguoiDung = $query->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác thực không chính xác hoặc email không khớp. Vui lòng kiểm tra lại email!',
            ]);
        }

        if ($nguoiDung->is_kich_hoat == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản này đã được xác thực trước đó. Bạn có thể đăng nhập ngay.',
            ]);
        }

        $nguoiDung->update([
            'is_kich_hoat' => 1,
            'ma_xac_thuc'  => null,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Xác thực tài khoản thành công! Bạn có thể đăng nhập ngay.',
        ]);
    }

    // ─── ĐĂNG NHẬP ───────────────────────────────────────────────
    public function dangNhap(DangNhapRequest $request)
    {
        $data = $request->validated();
        $email = trim($data['email']);
        $password = $data['mat_khau'];

        // Bước 1: Tìm người dùng theo email trong nguoi_dungs hoặc admins
        $user = NguoiDung::where('email', $email)->first();
        $admin = Admin::where('email', $email)->first();

        if (!$user && $admin && $admin->ma_nguoi_dung) {
            $user = NguoiDung::find($admin->ma_nguoi_dung);
        }

        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Email hoặc mật khẩu không đúng.',
            ]);
        }

        // Kiểm tra mật khẩu (hỗ trợ cả mật khẩu bảng nguoi_dungs và bảng admins)
        $passwordValid = Hash::check($password, $user->mat_khau);
        if (!$passwordValid && $admin && isset($admin->mat_khau)) {
            $passwordValid = Hash::check($password, $admin->mat_khau);
        }

        if (!$passwordValid) {
            return response()->json([
                'status'  => 0,
                'message' => 'Email hoặc mật khẩu không đúng.',
            ]);
        }

        // Bước 2: Kiểm tra đã xác thực email chưa
        if (isset($user->is_kich_hoat) && (int) $user->is_kich_hoat === 0) {
            return response()->json([
                'status'       => 0,
                'not_verified' => true,
                'email'        => $user->email,
                'message'      => 'Tài khoản chưa được kích hoạt. Vui lòng kiểm tra email để nhập mã OTP 8 số.',
            ]);
        }

        // Bước 3: Kiểm tra tài khoản bị khoá không (0 là tắt/khoá, 1 là hoạt động)
        if ((int) $user->trang_thai === 0) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản đã bị vô hiệu hoá. Vui lòng liên hệ Admin.',
            ]);
        }

        // Bước 4: Tạo Sanctum token
        $token = $user->createToken('nguoi_dung_token')->plainTextToken;

        // Bước 5: Nhận diện vai trò hệ thống & URL trang đích
        $adminLinked = $admin ?: Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $redirectUrl = '/client/home';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $redirectUrl = '/admin/thong-ke';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $redirectUrl = '/doitac/thong-ke';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? null;
        $danhSachChucNang = [];
        if ($maChucVuResolved) {
            $danhSachChucNang = DB::table('chuc_vu_chuc_nangs')
                ->where('ma_chuc_vu', $maChucVuResolved)
                ->pluck('ma_chuc_nang')
                ->map(fn($id) => (int) $id)
                ->toArray();
        } elseif ($isAdmin) {
            $danhSachChucNang = DB::table('chuc_nangs')->pluck('ma_chuc_nang')->map(fn($id) => (int) $id)->toArray();
        }

        return response()->json([
            'status'              => 1,
            'message'             => $isAdmin ? 'Đăng nhập thành công với vai trò Quản trị viên!' : 'Đăng nhập thành công!',
            'token'               => $token,
            'vai_tro'             => $vaiTro,
            'is_admin'            => $isAdmin,
            'is_doi_tac'          => $isDoiTac,
            'redirect'            => $redirectUrl,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'         => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                  => $user->ma_nguoi_dung,
                'ma_nguoi_dung'       => $user->ma_nguoi_dung,
                'ho_va_ten'           => $user->ho_va_ten,
                'ho_ten'              => $user->ho_va_ten,
                'email'               => $user->email,
                'ngay_sinh'           => $user->ngay_sinh,
                'vai_tro'             => $vaiTro,
                'is_admin'            => $isAdmin,
                'is_doi_tac'          => $isDoiTac,
                'id_chuc_vu'          => $maChucVuResolved,
                'ma_chuc_vu'          => $maChucVuResolved,
                'anh_dai_dien'        => $user->anh_dai_dien,
                'danh_sach_chuc_nang' => $danhSachChucNang,
            ],
            'admin' => $adminLinked ? [
                'ma_admin'      => $adminLinked->ma_admin,
                'ma_nguoi_dung' => $user->ma_nguoi_dung,
                'ho_ten'        => $adminLinked->ho_ten,
                'email'         => $adminLinked->email,
                'ma_chuc_vu'    => $adminLinked->ma_chuc_vu,
            ] : null,
        ]);
    }

    // ─── KIỂM TRA ĐĂNG NHẬP ──────────────────────────────────────
    public function kiemTraDangNhap(Request $request)
    {
        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return response()->json([
                'status'  => 0,
                'message' => 'Chưa có token.',
            ]);
        }

        // Tìm token trong database
        $accessToken = PersonalAccessToken::findToken($bearerToken);

        if (!$accessToken || !$accessToken->tokenable) {
            return response()->json([
                'status'  => 0,
                'message' => 'Token không hợp lệ hoặc đã hết hạn.',
            ]);
        }

        $user = $accessToken->tokenable;

        // Kiểm tra lại trạng thái tài khoản
        if ((isset($user->is_xac_thuc) && (int) $user->is_xac_thuc === 0) || (int) $user->trang_thai === 0) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản không hợp lệ hoặc đã bị tạm khoá.',
            ]);
        }

        $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dai_dien', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? null;
        $danhSachChucNang = [];
        if ($maChucVuResolved) {
            $danhSachChucNang = DB::table('chuc_vu_chuc_nangs')
                ->where('ma_chuc_vu', $maChucVuResolved)
                ->pluck('ma_chuc_nang')
                ->map(fn($id) => (int) $id)
                ->toArray();
        } elseif ($isAdmin) {
            $danhSachChucNang = DB::table('chuc_nangs')->pluck('ma_chuc_nang')->map(fn($id) => (int) $id)->toArray();
        }

        return response()->json([
            'status'              => 1,
            'message'             => 'Đã đăng nhập.',
            'vai_tro'             => $vaiTro,
            'is_admin'            => $isAdmin,
            'is_doi_tac'          => $isDoiTac,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'         => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                  => $user->ma_nguoi_dung,
                'ma_nguoi_dung'       => $user->ma_nguoi_dung,
                'ho_va_ten'           => $user->ho_va_ten,
                'ho_ten'              => $user->ho_va_ten,
                'email'               => $user->email,
                'ngay_sinh'           => $user->ngay_sinh,
                'vai_tro'             => $vaiTro,
                'is_admin'            => $isAdmin,
                'is_doi_tac'          => $isDoiTac,
                'id_chuc_vu'          => $maChucVuResolved,
                'ma_chuc_vu'          => $maChucVuResolved,
                'anh_dai_dien'        => $user->anh_dai_dien,
                'danh_sach_chuc_nang' => $danhSachChucNang,
            ],
            'admin' => $adminLinked ? [
                'ma_admin'      => $adminLinked->ma_admin,
                'ma_nguoi_dung' => $user->ma_nguoi_dung,
                'ho_ten'        => $adminLinked->ho_ten,
                'email'         => $adminLinked->email,
                'ma_chuc_vu'    => $adminLinked->ma_chuc_vu,
            ] : null,
        ]);
    }

    // ─── GỬI LẠI MÃ XÁC THỰC ─────────────────────────────────────
    public function guiLaiMa(Request $request)
    {
        $email = trim($request->email ?? '');
        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)->first();
        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tài khoản với email này.',
            ]);
        }

        if ($nguoiDung->is_kich_hoat == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản này đã được xác thực hoàn tất trước đó.',
            ]);
        }

        $newOtp = (string) random_int(10000000, 99999999);
        $nguoiDung->update(['ma_xac_thuc' => $newOtp]);

        try {
            sendMailJob::dispatch(
                $nguoiDung->email,
                "[Đà Nẵng Smart Travel] Mã Xác Thực Kích Hoạt Tài Khoản: {$newOtp}",
                'mail.xac_thuc_tai_khoan',
                [
                    'ho_va_ten'   => $nguoiDung->ho_va_ten,
                    'ma_xac_thuc' => $newOtp,
                ]
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi lại mail: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi lại mã xác thực 8 chữ số thành công. Vui lòng mở hộp thư email để kiểm tra!',
            'email'   => $nguoiDung->email,
        ]);
    }

    // ─── QUÊN MẬT KHẨU (GỬI MÃ OTP 8 SỐ) ─────────────────────────
    public function quenMatKhau(Request $request)
    {
        $email = trim($request->email ?? '');
        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)->first();
        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tài khoản liên kết với địa chỉ email này.',
            ]);
        }

        $otp = (string) random_int(10000000, 99999999);
        $nguoiDung->update(['ma_xac_thuc' => $otp]);

        $dataMail = [
            'ho_va_ten'   => $nguoiDung->ho_va_ten,
            'ma_xac_thuc' => $otp,
        ];

        try {
            sendMailJob::dispatch(
                $nguoiDung->email,
                "[Đà Nẵng Smart Travel] Mã Xác Thực Đặt Lại Mật Khẩu: {$otp}",
                'mail.quen_mat_khau',
                $dataMail
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi gửi mail quên mật khẩu: ' . $e->getMessage());
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đã gửi mã xác thực 8 chữ số đến email của bạn. Vui lòng mở hộp thư email để kiểm tra!',
            'email'   => $nguoiDung->email,
        ]);
    }

    // ─── ĐẶT MẬT KHẨU MỚI BẰNG MÃ 8 SỐ ───────────────────────────
    public function datMatKhauMoi(Request $request)
    {
        $email      = trim($request->email ?? '');
        $maXacThuc  = trim($request->ma_xac_thuc ?? $request->otp ?? '');
        $matKhauMoi = $request->mat_khau_moi ?? $request->newPassword ?? $request->mat_khau ?? '';

        if (!$email) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng cung cấp địa chỉ email.',
            ]);
        }

        if (!$maXacThuc) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã xác thực 8 chữ số từ email.',
            ]);
        }

        if (strlen($matKhauMoi) < 6) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            ]);
        }

        $nguoiDung = NguoiDung::where('email', $email)
            ->where('ma_xac_thuc', $maXacThuc)
            ->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác thực không chính xác hoặc đã hết hạn. Vui lòng kiểm tra lại!',
            ]);
        }

        $nguoiDung->update([
            'mat_khau'     => bcrypt($matKhauMoi),
            'ma_xac_thuc'  => null,
            'is_kich_hoat' => 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập ngay.',
        ]);
    }

    // ─── ĐĂNG XUẤT ───────────────────────────────────────────────
    public function dangXuat(Request $request)
    {
        $bearerToken = $request->bearerToken();
        if ($bearerToken) {
            $accessToken = PersonalAccessToken::findToken($bearerToken);
            if ($accessToken) {
                $accessToken->delete();
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Đăng xuất thành công!',
        ]);
    }
}
