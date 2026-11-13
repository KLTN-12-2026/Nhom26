<?php

namespace App\Http\Controllers;

use App\Models\TourDuLich;
use App\Models\HoSoDoiTac;
use App\Models\NguoiDung;
use App\Models\DatTour;
use App\Models\DanhMucDiaDiem;
use App\Models\DiaDiem;
use App\Models\DanhGia;
use App\Models\LichTrinh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    public function getData(Request $request)
    {
        $period = $request->period ?? 'all';
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;

        // --- 1. QUERY BẢNG ĐẶT TOUR (DAT_TOURS) KÈM BỘ LỌC NGÀY ---
        $bookingBase = DB::table('dat_tours')->whereNull('dat_tours.deleted_at');
        if ($dateFrom) {
            $bookingBase->whereDate('dat_tours.created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $bookingBase->whereDate('dat_tours.created_at', '<=', $dateTo);
        }

        // Clone query để tính toán các chỉ số
        $allBookings = (clone $bookingBase)
            ->leftJoin('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->leftJoin('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.ma_don_hang',
                'dat_tours.ma_nguoi_dung',
                'dat_tours.so_nguoi',
                'dat_tours.tong_tien',
                'dat_tours.so_tien_giam',
                'dat_tours.thanh_tien',
                'dat_tours.trang_thai',
                'dat_tours.ghi_chu',
                'dat_tours.created_at',
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh as tour_hinh_anh',
                'tour_du_lichs.gia_nguoi_lon',
                'ho_so_doi_tacs.ten_cong_ty as ten_doi_tac',
                'nguoi_dungs.ho_va_ten as ten_khach_hang',
                'nguoi_dungs.email as email_khach_hang',
                'nguoi_dungs.so_dien_thoai as sdt_khach_hang'
            )
            ->orderBy('dat_tours.created_at', 'desc')
            ->get();

        $totalBookings = $allBookings->count();
        $totalGMVNum = (float) $allBookings->sum('thanh_tien');
        $totalOriginalRevenue = (float) $allBookings->sum('tong_tien');
        $totalDiscount = (float) $allBookings->sum('so_tien_giam');
        $platformFeeNum = $totalGMVNum * 0.10; // Phí hoa hồng sàn 10%
        $totalTourists = (int) $allBookings->sum('so_nguoi');

        // --- 2. BIỂU ĐỒ 1: DOANH THU & ĐƠN ĐẶT THEO THỜI GIAN (TIMELINE) ---
        // Nhóm theo ngày hoặc tháng từ dữ liệu thực tế
        $timelineGrouped = $allBookings->groupBy(function ($item) {
            return date('d/m', strtotime($item->created_at));
        });

        $timelineRevenue = [];
        foreach ($timelineGrouped as $dateKey => $items) {
            $dayRev = (float) $items->sum('thanh_tien');
            $dayCount = $items->count();
            $dayTourists = (int) $items->sum('so_nguoi');
            $timelineRevenue[] = [
                'label'    => $dateKey,
                'revenue'  => $dayRev,
                'val'      => round($dayRev / 1000000, 2), // Triệu đồng
                'orders'   => $dayCount,
                'tourists' => $dayTourists
            ];
        }

        // Nếu ít hơn 3 mốc, nhóm theo tháng
        $monthlyRevenue = [];
        $byMonthGroup = $allBookings->groupBy(function ($item) {
            return 'T' . date('m', strtotime($item->created_at));
        });
        foreach ($byMonthGroup as $mKey => $items) {
            $mRev = (float) $items->sum('thanh_tien');
            $monthlyRevenue[] = [
                'month'   => $mKey,
                'val'     => round($mRev / 1000000, 2),
                'revenue' => $mRev,
                'orders'  => $items->count()
            ];
        }

        // --- 3. BIỂU ĐỒ 2: CƠ CẤU TRẠNG THÁI ĐƠN HÀNG (DAT_TOURS) ---
        $statusLabels = [
            'da_xac_nhan'  => 'Đã xác nhận',
            'hoan_thanh'   => 'Hoàn thành',
            'cho_xac_nhan' => 'Chờ xác nhận',
            'da_huy'       => 'Đã hủy',
            'tu_choi'      => 'Từ chối'
        ];
        $statusColors = [
            'da_xac_nhan'  => '#126782',
            'hoan_thanh'   => '#15803D',
            'cho_xac_nhan' => '#B45309',
            'da_huy'       => '#B91C1C',
            'tu_choi'      => '#64748B'
        ];

        $statusGrouped = $allBookings->groupBy('trang_thai');
        $statusDistribution = [];
        foreach ($statusGrouped as $stKey => $items) {
            $count = $items->count();
            $pct = $totalBookings > 0 ? round(($count / $totalBookings) * 100, 1) : 0;
            $statusDistribution[] = [
                'key'         => $stKey,
                'label'       => $statusLabels[$stKey] ?? ucfirst($stKey),
                'count'       => $count,
                'percentage'  => $pct,
                'revenue'     => (float) $items->sum('thanh_tien'),
                'revenue_str' => number_format((float) $items->sum('thanh_tien'), 0, ',', '.') . ' đ',
                'color'       => $statusColors[$stKey] ?? '#126782'
            ];
        }

        // --- 4. BIỂU ĐỒ 3: PHÂN BỔ ĐỊA ĐIỂM THEO DANH MỤC (DANH_MUC_DIA_DIEMS & DIA_DIEMS) ---
        $categories = DB::table('danh_muc_dia_diems')
            ->leftJoin('dia_diems', 'danh_muc_dia_diems.ma_danh_muc', '=', 'dia_diems.ma_danh_muc')
            ->select(
                'danh_muc_dia_diems.ma_danh_muc',
                'danh_muc_dia_diems.ten_danh_muc',
                DB::raw('count(dia_diems.ma_dia_diem) as count_poi'),
                DB::raw('count(case when dia_diems.osm_id is not null then 1 end) as osm_linked_count')
            )
            ->groupBy('danh_muc_dia_diems.ma_danh_muc', 'danh_muc_dia_diems.ten_danh_muc')
            ->orderBy('count_poi', 'desc')
            ->get();

        $totalPois = (int) DB::table('dia_diems')->whereNull('deleted_at')->count();
        $categoryDistribution = [];
        $catColors = ['#126782', '#17BEBB', '#102A43', '#1D4ED8', '#FFB454', '#15803D', '#B45309', '#C2410C', '#64748B', '#0284C7'];

        foreach ($categories as $idx => $cat) {
            $pct = $totalPois > 0 ? round(($cat->count_poi / $totalPois) * 100, 1) : 0;
            $categoryDistribution[] = [
                'id'               => $cat->ma_danh_muc,
                'name'             => $cat->ten_danh_muc,
                'count'            => (int) $cat->count_poi,
                'osm_linked'       => (int) $cat->osm_linked_count,
                'percentage'       => $pct,
                'color'            => $catColors[$idx % count($catColors)]
            ];
        }

        // --- 5. BIỂU ĐỒ 4: PHÂN TÍCH ĐÁNH GIÁ & SAO TRẢI NGHIỆM (DANH_GIAS) ---
        $reviews = DB::table('danh_gias')->whereNull('deleted_at')->get();
        $totalReviews = $reviews->count();
        $avgScore = $totalReviews > 0 ? round($reviews->avg('so_sao'), 1) : 5.0;

        $starCounts = [
            5 => $reviews->where('so_sao', 5)->count(),
            4 => $reviews->where('so_sao', 4)->count(),
            3 => $reviews->where('so_sao', 3)->count(),
            2 => $reviews->where('so_sao', 2)->count(),
            1 => $reviews->where('so_sao', 1)->count()
        ];
        $positiveCount = $starCounts[5] + $starCounts[4];
        $neutralCount = $starCounts[3];
        $negativeCount = $starCounts[2] + $starCounts[1];

        $reviewDistribution = [
            'total'          => $totalReviews,
            'avg_score'      => $avgScore,
            'positive_pct'   => $totalReviews > 0 ? round(($positiveCount / $totalReviews) * 100, 1) : 100,
            'neutral_pct'    => $totalReviews > 0 ? round(($neutralCount / $totalReviews) * 100, 1) : 0,
            'negative_pct'   => $totalReviews > 0 ? round(($negativeCount / $totalReviews) * 100, 1) : 0,
            'positive_count' => $positiveCount,
            'neutral_count'  => $neutralCount,
            'negative_count' => $negativeCount,
            'stars'          => [
                ['star' => 5, 'count' => $starCounts[5], 'pct' => $totalReviews > 0 ? round(($starCounts[5] / $totalReviews) * 100, 1) : 0],
                ['star' => 4, 'count' => $starCounts[4], 'pct' => $totalReviews > 0 ? round(($starCounts[4] / $totalReviews) * 100, 1) : 0],
                ['star' => 3, 'count' => $starCounts[3], 'pct' => $totalReviews > 0 ? round(($starCounts[3] / $totalReviews) * 100, 1) : 0],
                ['star' => 2, 'count' => $starCounts[2], 'pct' => $totalReviews > 0 ? round(($starCounts[2] / $totalReviews) * 100, 1) : 0],
                ['star' => 1, 'count' => $starCounts[1], 'pct' => $totalReviews > 0 ? round(($starCounts[1] / $totalReviews) * 100, 1) : 0],
            ]
        ];

        // --- 6. BIỂU ĐỒ 5: THỐNG KÊ LỊCH TRÌNH AI TRAVEL PLANNER (LICH_TRINHS) ---
        $itineraries = DB::table('lich_trinhs')->whereNull('deleted_at')->get();
        $totalItineraries = $itineraries->count();
        $avgAiBudget = (float) ($itineraries->avg('tong_ngan_sach') ?? 0);
        $avgMatchRate = (float) ($itineraries->avg('ti_le_phu_hop') ?? 95.0);

        $transportGrouped = $itineraries->groupBy('phuong_tien');
        $transportStats = [];
        $vehicleNames = [
            'xe_may' => 'Xe máy du lịch',
            'o_to'   => 'Ô tô / Xe riêng',
            'xe_bus' => 'Xe bus công cộng',
            'di_bo'  => 'Đi bộ dạo phố'
        ];
        foreach ($transportGrouped as $vKey => $vItems) {
            $vCount = $vItems->count();
            $transportStats[] = [
                'vehicle'    => $vKey,
                'name'       => $vehicleNames[$vKey] ?? ucfirst($vKey),
                'count'      => $vCount,
                'percentage' => $totalItineraries > 0 ? round(($vCount / $totalItineraries) * 100, 1) : 0,
                'avg_budget' => number_format((float)$vItems->avg('tong_ngan_sach'), 0, ',', '.') . ' đ'
            ];
        }

        // --- 7. BẢNG XẾP HẠNG TOP TOUR THEO DOANH THU THỰC TẾ ---
        $tourBookingsGroup = $allBookings->groupBy('ma_tour');
        $topTours = [];
        $rank = 1;

        // Lấy tất cả tour để xếp hạng (tour có đơn trước, sau đó là tour chưa có đơn)
        $allTours = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->select(
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour as name',
                'tour_du_lichs.gia_nguoi_lon as price',
                'tour_du_lichs.hinh_anh',
                'ho_so_doi_tacs.ten_cong_ty as agency'
            )
            ->get();

        foreach ($allTours as $t) {
            $tBookings = $tourBookingsGroup->get($t->ma_tour, collect());
            $tRevenue = (float) $tBookings->sum('thanh_tien');
            $tSeats = (int) $tBookings->sum('so_nguoi');
            $tCount = $tBookings->count();

            $topTours[] = [
                'ma_tour'     => $t->ma_tour,
                'name'        => $t->name,
                'agency'      => $t->agency ?? 'Doanh nghiệp Lữ Hành Đà Nẵng',
                'price'       => (float) $t->price,
                'price_str'   => number_format((float) $t->price, 0, ',', '.') . ' đ',
                'orders'      => $tCount,
                'seats'       => $tSeats,
                'revenue_raw' => $tRevenue,
                'revenue'     => number_format($tRevenue, 0, ',', '.') . ' đ',
                'rating'      => '5.0★',
                'image'       => $t->hinh_anh ?? 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=100&auto=format&fit=crop'
            ];
        }

        // Sắp xếp top tour theo doanh thu thực tế giảm dần
        usort($topTours, function ($a, $b) {
            return $b['revenue_raw'] <=> $a['revenue_raw'];
        });

        // Gán rank 1, 2, 3...
        foreach ($topTours as $i => &$tt) {
            $tt['rank'] = $i + 1;
        }
        unset($tt);

        // --- 8. TỔNG HỢP KPI HỆ THỐNG ---
        $totalUsers = NguoiDung::whereNull('deleted_at')->count();
        $totalPartners = HoSoDoiTac::whereNull('deleted_at')->count();
        $totalTours = TourDuLich::whereNull('deleted_at')->count();
        $totalCategories = DanhMucDiaDiem::count();

        // --- 9. CHI TIẾT ĐỂ HIỂN THỊ KHI BẤM VÀO BIỂU ĐỒ (DRILL-DOWN MODALS) ---
        // 9.1 Chi tiết tất cả đơn đặt tour
        $detailedBookings = $allBookings->map(function ($item) {
            return [
                'id'              => $item->ma_dat_tour,
                'order_code'      => $item->ma_don_hang ?? ('ORD-' . $item->ma_dat_tour),
                'tour_name'       => $item->ten_tour,
                'partner_name'    => $item->ten_doi_tac,
                'customer_name'   => $item->ten_khach_hang,
                'customer_phone'  => $item->sdt_khach_hang,
                'customer_email'  => $item->email_khach_hang,
                'guests'          => $item->so_nguoi,
                'total_amount'    => number_format($item->tong_tien, 0, ',', '.') . ' đ',
                'discount_amount' => number_format($item->so_tien_giam, 0, ',', '.') . ' đ',
                'net_amount'      => number_format($item->thanh_tien, 0, ',', '.') . ' đ',
                'status'          => $item->trang_thai,
                'note'            => $item->ghi_chu,
                'created_at'      => date('d/m/Y H:i', strtotime($item->created_at))
            ];
        });

        // 9.2 Chi tiết tất cả địa điểm POI
        $detailedPois = DB::table('dia_diems')
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do',
                'dia_diems.osm_id',
                'dia_diems.gia_tham_khao',
                'dia_diems.thoi_luong_tham_quan',
                'danh_muc_dia_diems.ten_danh_muc'
            )
            ->whereNull('dia_diems.deleted_at')
            ->get()
            ->map(function ($p) {
                return [
                    'id'            => $p->ma_dia_diem,
                    'name'          => $p->ten_dia_diem,
                    'category'      => $p->ten_danh_muc ?? 'Chưa phân loại',
                    'address'       => $p->dia_chi ?? 'Đà Nẵng',
                    'osm_id'        => $p->osm_id,
                    'coordinates'   => ($p->vi_do && $p->kinh_do) ? "{$p->vi_do}, {$p->kinh_do}" : 'Chưa có',
                    'price'         => number_format($p->gia_tham_khao, 0, ',', '.') . ' đ',
                    'duration'      => $p->thoi_luong_tham_quan ? "{$p->thoi_luong_tham_quan} phút" : '60 phút'
                ];
            });

        // 9.3 Chi tiết các kế hoạch AI Planner
        $detailedItineraries = DB::table('lich_trinhs')
            ->leftJoin('nguoi_dungs', 'lich_trinhs.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->select(
                'lich_trinhs.ma_lich_trinh',
                'lich_trinhs.ten_lich_trinh',
                'lich_trinhs.tong_ngan_sach',
                'lich_trinhs.so_nguoi',
                'lich_trinhs.phuong_tien',
                'lich_trinhs.ti_le_phu_hop',
                'lich_trinhs.created_at',
                'nguoi_dungs.ho_va_ten as creator_name'
            )
            ->whereNull('lich_trinhs.deleted_at')
            ->get()
            ->map(function ($it) {
                return [
                    'id'         => $it->ma_lich_trinh,
                    'title'      => $it->ten_lich_trinh,
                    'creator'    => $it->creator_name ?? 'Du khách',
                    'budget'     => number_format($it->tong_ngan_sach, 0, ',', '.') . ' đ',
                    'guests'     => $it->so_nguoi,
                    'vehicle'    => $it->phuong_tien === 'xe_may' ? 'Xe máy' : 'Ô tô riêng',
                    'match_rate' => $it->ti_le_phu_hop ? "{$it->ti_le_phu_hop}%" : '98%',
                    'created_at' => date('d/m/Y', strtotime($it->created_at))
                ];
            });

        return response()->json([
            'status'               => true,
            'period'               => $period,
            'stats'                => [
                'gmv'               => number_format($totalGMVNum, 0, ',', '.'),
                'gmv_raw'           => $totalGMVNum,
                'original_revenue'  => number_format($totalOriginalRevenue, 0, ',', '.'),
                'total_discount'    => number_format($totalDiscount, 0, ',', '.'),
                'platform_fee'      => number_format($platformFeeNum, 0, ',', '.'),
                'platform_fee_raw'  => $platformFeeNum,
                'total_bookings'    => $totalBookings,
                'total_tourists'    => $totalTourists,
                'total_users'       => $totalUsers,
                'total_partners'    => $totalPartners,
                'total_tours'       => $totalTours,
                'total_pois'        => $totalPois,
                'total_categories'  => $totalCategories,
                'total_itineraries' => $totalItineraries,
                'avg_ai_budget'     => number_format($avgAiBudget, 0, ',', '.') . ' đ',
                'avg_match_rate'    => round($avgMatchRate, 1) . '%',
                'avg_score'         => $avgScore,
                'total_reviews'     => $totalReviews
            ],
            // Biểu đồ 1
            'timelineRevenue'      => $timelineRevenue,
            'monthlyRevenue'       => $monthlyRevenue,
            // Biểu đồ 2
            'statusDistribution'   => $statusDistribution,
            // Biểu đồ 3
            'categoryDistribution' => $categoryDistribution,
            // Biểu đồ 4
            'reviewDistribution'   => $reviewDistribution,
            // Biểu đồ 5
            'transportStats'       => $transportStats,
            // Biểu đồ 6 / Bảng xếp hạng
            'topTours'             => $topTours,
            // Dữ liệu chi tiết cho modal drill-down
            'details'              => [
                'bookings'    => $detailedBookings,
                'tours'       => $topTours,
                'pois'        => $detailedPois,
                'itineraries' => $detailedItineraries
            ]
        ]);
    }
}
