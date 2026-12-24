const ImageDialog = {
    props: { src: String },
    emits: ['close'],
    watch: {
        // Đồng bộ hộp thoại khi đường dẫn ảnh thay đổi.
        src() {
            this.syncDialog();
        },
    },
    // Đồng bộ trạng thái hộp thoại khi được tạo.
    mounted() {
        this.syncDialog();
    },
    // Đóng hộp thoại trước khi xóa component.
    beforeUnmount() {
        if (this.$refs.dialog.open) {
            this.$refs.dialog.close();
        }
    },
    methods: {
        // Mở hoặc đóng hộp thoại theo ảnh đang chọn.
        syncDialog() {
            const dialog = this.$refs.dialog;
            if (this.src && !dialog.open) {
                dialog.showModal();
            }
            else if (!this.src && dialog.open) {
                dialog.close();
            }
        },
        // Thông báo yêu cầu đóng hộp thoại ảnh.
        close() {
            this.$emit('close');
        },
        // Đóng hộp thoại khi bấm vào vùng nền.
        closeOutside(event) {
            if (event.target === event.currentTarget) {
                this.close();
            }
        },
    },
    template: '#image-dialog-template',
};
