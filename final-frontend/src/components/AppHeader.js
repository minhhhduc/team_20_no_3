const AppHeader = {
    components: { AvatarImage },
    emits: ['error'],
    // Khởi tạo thông tin phiên và trạng thái menu.
    data() {
        return {
            session,
            open: false,
        };
    },
    // Lắng nghe thao tác bấm ngoài menu tài khoản.
    mounted() {
        document.addEventListener('click', this.closeOutside);
    },
    // Hủy lắng nghe thao tác bấm ngoài menu.
    beforeUnmount() {
        document.removeEventListener('click', this.closeOutside);
    },
    methods: {
        // Đóng menu tài khoản khi bấm ra ngoài.
        closeOutside(event) {
            if (!this.$refs.menu?.contains(event.target)) {
                this.open = false;
            }
        },
        // Gửi yêu cầu đăng xuất và hiển thị lỗi nếu có.
        async signOut() {
            try {
                await logout();
            } catch (error) {
                this.$emit('error', error.message);
            }
        },
    },
    template: '#app-header-template',
};
