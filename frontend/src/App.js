const App = {
    template: '#app-template',
    components: { AppHeader, FeedbackMessage, LoginView, HomeView },
    // Khởi tạo phiên và trạng thái tải trang.
    data() {
        return {
            session,
            error: '',
            loading: true,
        };
    },
    computed: {
        // Chọn tiêu đề theo trạng thái đăng nhập.
        title() {
            return this.session.identity ? 'TRANG CHỦ' : 'ĐĂNG NHẬP';
        },
    },
    methods: {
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
    // Đọc phiên đăng nhập khi mở ứng dụng.
    mounted() {
        this.initialize();
    },
};
