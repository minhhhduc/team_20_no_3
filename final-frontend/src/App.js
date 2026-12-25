const App = {
    template: '#app-template',
    components: { AppHeader, FeedbackMessage, LoginView, HomeView, CustomerSearchView },
    // Khởi tạo phiên, điều hướng và trạng thái tải trang.
    data() {
        return {
            session,
            hash: location.hash.slice(1) || 'home',
            error: '',
            loading: true,
        };
    },
    computed: {
        // Đọc tên màn hình từ hash URL.
        route() {
            return this.hash.split('?')[0];
        },
        // Chọn màn hình theo phiên và đường dẫn.
        screen() {
            if (this.session.identity) {
                if (this.route === 'customers' && this.session.identity.role === 'user') {
                    return 'customers';
                }
                return 'home';
            }
            return 'login';
        },
        // Chọn tiêu đề cho màn hình hiện tại.
        title() {
            const titles = { customers: 'KHÁCH HÀNG', home: 'TRANG CHỦ', login: 'ĐĂNG NHẬP' };
            return titles[this.screen];
        },
    },
    methods: {
        // Cập nhật điều hướng khi hash URL thay đổi.
        readRoute() {
            this.hash = location.hash.slice(1) || 'home';
            this.error = '';
        },
        // Tải phiên đăng nhập từ máy chủ.
        async initialize() {
            this.loading = true;
            this.error = '';
            try {
                await loadSession();
            } catch (error) {
                this.error = error.message;
            } finally {
                this.loading = false;
            }
        },
    },
    // Đọc phiên và lắng nghe thay đổi đường dẫn.
    mounted() {
        window.addEventListener('hashchange', this.readRoute);
        this.initialize();
    },
    // Hủy lắng nghe khi đóng ứng dụng.
    beforeUnmount() {
        window.removeEventListener('hashchange', this.readRoute);
    },
};
