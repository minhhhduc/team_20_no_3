const ActivationView = {
    components: { FeedbackMessage },
    props: { token: { type: String, default: '' } },
    // Khởi tạo trạng thái kiểm tra liên kết kích hoạt.
    data() {
        return {
            message: 'Đang kiểm tra liên kết kích hoạt…',
            failed: false,
            busy: true,
        };
    },
    // Kiểm tra token và kích hoạt tài khoản khi mở trang.
    async mounted() {
        try {
            if (!this.token) {
                throw new Error('Liên kết kích hoạt không hợp lệ hoặc đã được sử dụng.');
            }
            const result = await request('activate', { method: 'POST', body: { token: this.token } });
            this.message = result.message;
        } catch (error) {
            this.failed = true;
            this.message = error.message;
        } finally {
            this.busy = false;
        }
    },
    template: '#activation-view-template',
};
