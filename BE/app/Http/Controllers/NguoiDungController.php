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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class NguoiDungController extends Controller
{
    /**
     * Lấy danh sách toàn bộ người dùng (kèm chức vụ)
     */
    public function getData()
    {
        $data = NguoiDung::leftJoin('chuc_vus', 'nguoi_dungs.id_chuc_vu', '=', 'chuc_vus.ma_chuc_vu')
            ->select(
                'nguoi_dungs.ma_nguoi_dung as id',
                'nguoi_dungs.ma_nguoi_dung',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.ho_ten',
                'nguoi_dungs.email',
                'nguoi_dungs.so_dien_thoai',
                'nguoi_dungs.dia_chi',
                'nguoi_dungs.anh_dai_dien',
                'nguoi_dungs.is_xac_thuc',
                'nguoi_dungs.trang_thai',
                'chuc_vus.ten_chuc_vu',
                'nguoi_dungs.id_chuc_vu'
            )
            ->orderBy('nguoi_dungs.ma_nguoi_dung', 'desc')
            ->get();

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
                'ho_ten',
                'email'
            )
            ->where(function ($q) {
                $q->where('trang_thai', 1)->orWhere('trang_thai', 'hoat_dong');
            })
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
        NguoiDung::create([
            'ho_va_ten'     => $request->ho_va_ten,
            'ho_ten'        => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'mat_khau'      => Hash::make($request->mat_khau),
            'anh_dai_dien'  => $request->anh_dai_dien,
            'trang_thai'    => $request->trang_thai ?? 1,
            'id_chuc_vu'    => $request->id_chuc_vu ?? 1,
            'is_xac_thuc'   => 1,
        ]);

        return response()->json([
            'status'  => 1,
            'message' => 'Tạo người dùng thành công',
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
        $updateData = [
            'ho_va_ten'     => $request->ho_va_ten,
            'ho_ten'        => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'anh_dai_dien'  => $request->anh_dai_dien,
            'trang_thai'    => $request->trang_thai ?? 1,
            'id_chuc_vu'    => $request->id_chuc_vu ?? 1,
        ];

        if ($request->filled('mat_khau')) {
            $updateData['mat_khau'] = Hash::make($request->mat_khau);
        }

        NguoiDung::where('ma_nguoi_dung', $id)->update($updateData);

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật người dùng thành công',
        ]);
    }

    public function update(UpdateNguoiDungRequest $request)
    {
        return $this->capNhat($request);
    }

    /**
     * Xóa người dùng (Soft Delete)
     */
    public function destroy(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        NguoiDung::where('ma_nguoi_dung', $id)->delete();

        return response()->json([
            'status'  => 1,
            'message' => 'Xóa người dùng thành công'
        ]);
    }

    /**
     * Bật / tắt trạng thái hoạt động của người dùng
     */
    public function doiTrangThai(Request $request)
    {
        $id = $request->id ?? $request->ma_nguoi_dung;
        $nguoiDung = NguoiDung::where('ma_nguoi_dung', $id)->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy người dùng!',
            ]);
        }

        $currentStatus = ($nguoiDung->trang_thai == 1 || $nguoiDung->trang_thai === 'hoat_dong') ? 1 : 0;
        $nguoiDung->trang_thai = $currentStatus == 1 ? 0 : 1;
        $nguoiDung->save();

        return response()->json([
            'status'  => 1,
            'message' => 'Đổi trạng thái thành công'
        ]);
    }

    public function changeStatus(Request $request)
    {
        return $this->doiTrangThai($request);
    }

    // ─── ĐĂNG KÝ ─────────────────────────────────────────────────
    public function dangKy(DangKyRequest $request)
    {
        $data = $request->validated();
        $hash = (string) Str::uuid();

        $data['ho_ten']      = $data['ho_va_ten'];
        $data['mat_khau']    = bcrypt($data['mat_khau']);
        $data['is_xac_thuc'] = 0;       // Chưa xác thực
        $data['trang_thai']  = 1;        // Tài khoản hoạt động
        $data['ma_xac_thuc'] = $hash;   // Mã UUID kích hoạt
        $data['id_chuc_vu']  = 1;        // Chức vụ mặc định
        unset($data['xac_nhan_mk']);     // Bỏ trường này, không có trong DB

        $nguoiDung = NguoiDung::create($data);

        $dataMail = [
            'ho_va_ten'   => $nguoiDung->ho_va_ten ?? $nguoiDung->ho_ten,
            'ma_xac_thuc' => $nguoiDung->ma_xac_thuc,
        ];

        try {
            sendMailJob::dispatch(
                $nguoiDung->email,
                'Xác thực tài khoản Smart Travel',
                'mail.xac_thuc_tai_khoan',
                $dataMail
            );
        } catch (\Throwable $e) {
            Log::error('Lỗi dispatch mail xác thực: ' . $e->getMessage());
        }

        return response()->json([
            'status'      => 1,
            'message'     => 'Đăng ký tài khoản thành công! Vui lòng kiểm tra email để xác thực.',
            'ma_xac_thuc' => $hash, // Phục vụ tiện lợi test trực tiếp trên dev
            'email'       => $nguoiDung->email,
        ], 200);
    }

    // ─── XÁC THỰC ────────────────────────────────────────────────
    public function xacThuc(Request $request)
    {
        $ma = trim($request->input('ma_xac_thuc') ?? $request->input('otp') ?? '');

        if (!$ma) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã xác thực.',
            ]);
        }

        $nguoiDung = NguoiDung::where('ma_xac_thuc', $ma)->first();

        if (!$nguoiDung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã xác thực không hợp lệ hoặc đã hết hạn.',
            ]);
        }

        if ($nguoiDung->is_xac_thuc == 1) {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản này đã được xác thực trước đó.',
            ]);
        }

        $nguoiDung->update([
            'is_xac_thuc' => 1,
            'ma_xac_thuc' => null,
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

        // Bước 1: Kiểm tra email + mật khẩu
        $user = NguoiDung::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['mat_khau'], $user->mat_khau)) {
            return response()->json([
                'status'  => 0,
                'message' => 'Email hoặc mật khẩu không đúng.',
            ]);
        }

        // Bước 2: Kiểm tra đã xác thực email chưa
        if ($user->is_xac_thuc == 0) {
            return response()->json([
                'status'       => 0,
                'not_verified' => true,
                'email'        => $user->email,
                'message'      => 'Tài khoản chưa được xác thực. Vui lòng kiểm tra email.',
            ]);
        }

        // Bước 3: Kiểm tra tài khoản bị khoá không
        if ($user->trang_thai === 0 || $user->trang_thai === '0' || $user->trang_thai === 'bi_khoa') {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản đã bị vô hiệu hoá. Vui lòng liên hệ Admin.',
            ]);
        }

        // Bước 4: Tạo Sanctum token
        $token = $user->createToken('nguoi_dung_token')->plainTextToken;

        // Bước 5: Nhận diện vai trò hệ thống & URL trang đích
        $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dung', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $redirectUrl = '/client/home';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || $user->id_chuc_vu == 1 || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $redirectUrl = '/admin/thong-ke';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $redirectUrl = '/doitac/thong-ke';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? $user->id_chuc_vu ?? 1;
        $danhSachChucNang = \Illuminate\Support\Facades\DB::table('chuc_vu_chuc_nangs')
            ->where('ma_chuc_vu', $maChucVuResolved)
            ->pluck('ma_chuc_nang')
            ->map(fn($id) => (int) $id)
            ->toArray();

        return response()->json([
            'status'             => 1,
            'message'            => $isAdmin ? 'Đăng nhập thành công với vai trò Quản trị viên!' : 'Đăng nhập thành công!',
            'token'              => $token,
            'vai_tro'            => $vaiTro,
            'is_admin'           => $isAdmin,
            'is_doi_tac'         => $isDoiTac,
            'redirect'           => $redirectUrl,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'        => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                 => $user->ma_nguoi_dung,
                'ma_nguoi_dung'      => $user->ma_nguoi_dung,
                'ho_va_ten'          => $user->ho_va_ten ?? $user->ho_ten,
                'ho_ten'             => $user->ho_ten ?? $user->ho_va_ten,
                'email'              => $user->email,
                'vai_tro'            => $vaiTro,
                'is_admin'           => $isAdmin,
                'is_doi_tac'         => $isDoiTac,
                'id_chuc_vu'         => $maChucVuResolved,
                'ma_chuc_vu'         => $maChucVuResolved,
                'anh_dai_dien'       => $user->anh_dai_dien,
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
        if ($user->is_xac_thuc == 0 || $user->trang_thai === 0 || $user->trang_thai === '0' || $user->trang_thai === 'bi_khoa') {
            return response()->json([
                'status'  => 0,
                'message' => 'Tài khoản không hợp lệ hoặc đã bị tạm khoá.',
            ]);
        }

        $adminLinked = Admin::where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->orWhere('email', $user->email)
            ->first();

        $doiTacLinked = HoSoDoiTac::where('ma_nguoi_dung', $user->ma_nguoi_dung)->first();

        $vaiTro = 'khach_hang';
        $isAdmin = false;
        $isDoiTac = false;

        if ($adminLinked || $user->id_chuc_vu == 1 || str_contains(strtolower($user->email), 'admin')) {
            $vaiTro = 'admin';
            $isAdmin = true;
        } elseif ($doiTacLinked || str_contains(strtolower($user->email), 'doitac')) {
            $vaiTro = 'doitac';
            $isDoiTac = true;
        }

        $maChucVuResolved = $adminLinked->ma_chuc_vu ?? $user->id_chuc_vu ?? 1;
        $danhSachChucNang = \Illuminate\Support\Facades\DB::table('chuc_vu_chuc_nangs')
            ->where('ma_chuc_vu', $maChucVuResolved)
            ->pluck('ma_chuc_nang')
            ->map(fn($id) => (int) $id)
            ->toArray();

        return response()->json([
            'status'             => 1,
            'message'            => 'Đã đăng nhập.',
            'vai_tro'            => $vaiTro,
            'is_admin'           => $isAdmin,
            'is_doi_tac'         => $isDoiTac,
            'danh_sach_chuc_nang' => $danhSachChucNang,
            'permissions'        => $danhSachChucNang,
            'nguoi_dung' => [
                'id'                 => $user->ma_nguoi_dung,
                'ma_nguoi_dung'      => $user->ma_nguoi_dung,
                'ho_va_ten'          => $user->ho_va_ten ?? $user->ho_ten,
                'ho_ten'             => $user->ho_ten ?? $user->ho_va_ten,
                'email'              => $user->email,
                'vai_tro'            => $vaiTro,
                'is_admin'           => $isAdmin,
                'is_doi_tac'         => $isDoiTac,
                'id_chuc_vu'         => $maChucVuResolved,
                'ma_chuc_vu'         => $maChucVuResolved,
                'anh_dai_dien'       => $user->anh_dai_dien,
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
