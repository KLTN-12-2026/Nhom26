import api from "@/axios";

export default function checkLogin(to, from, next) {
    const token = localStorage.getItem("xs")
        || localStorage.getItem("token_admin")
        || localStorage.getItem("admin_token")
        || localStorage.getItem("nguoi_dung_token")
        || localStorage.getItem("token");

    if (!token) {
        next("/dang-nhap");
        return;
    }

    api.get("/api/kiem-tra-dang-nhap")
        .then((res) => {
            if (res.data.status == 1) {
                next();
            } else {
                localStorage.removeItem("xs");
                localStorage.removeItem("token_admin");
                localStorage.removeItem("admin_token");
                localStorage.removeItem("nguoi_dung_token");
                localStorage.removeItem("token");
                localStorage.removeItem("nguoi_dung");
                localStorage.removeItem("admin");
                next("/dang-nhap");
            }
        })
        .catch(() => {
            localStorage.removeItem("xs");
            localStorage.removeItem("token_admin");
            localStorage.removeItem("admin_token");
            localStorage.removeItem("nguoi_dung_token");
            localStorage.removeItem("token");
            localStorage.removeItem("nguoi_dung");
            localStorage.removeItem("admin");
            next("/dang-nhap");
        });
}
