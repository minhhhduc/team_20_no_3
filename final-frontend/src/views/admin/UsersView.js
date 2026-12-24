const UsersView = {
    components: { FeedbackMessage, AvatarImage, ImageDialog, PaginationBar },
    template: '#users-view-template',
    // Khởi tạo bộ lọc, phân trang và trạng thái danh sách.
    data() {
        return {
            filters: {
                q: '',
                status: '',
                reset: false,
                per_page: 10,
            },
            items: [],
            pagination: {
                page: 1,
                per_page: 10,
                total: 0,
                total_pages: 1,
            },
            loading: false,
            acting: false,
            message: '',
            isError: false,
            image: '',
            confirmation: '',
            pendingMethod: '',
            pendingBody: null,
            statuses: ['Chưa kích hoạt', 'Hoạt động', 'Bị khóa'],
            applied: {
                q: '',
                status: '',
                reset_requested: '0',
                per_page: 10,
            },
        };
    },
    // Tải danh sách người dùng khi mở trang.
    mounted() {
        this.load();
    },
    methods: {
        avatarUrl,
        // Tải một trang user theo bộ lọc đã áp dụng.
        async load(page = 1) {
            this.loading = true;
            try {
                const { data } = await request('users', { query: { ...this.applied, page } });
                this.items = data.items;
                this.pagination = data.pagination;
                if (page > data.pagination.total_pages) {
                    await this.load(data.pagination.total_pages);
                }
            } catch (error) {
                this.message = error.message;
                this.isError = true;
            } finally {
                this.loading = false;
            }
        },
        // Áp dụng bộ lọc và quay về trang đầu.
        async search() {
            if (this.loading || this.acting) {
                return;
            }
            this.message = '';
            this.isError = false;
            this.applied = {
                q: this.filters.q,
                status: this.filters.status,
                reset_requested: this.filters.reset ? '1' : '0',
                per_page: this.filters.per_page,
            };
            await this.load(1);
        },
        // Gửi yêu cầu khóa tài khoản đang hoạt động.
        lockUser(user) {
            return this.sendUserRequest('POST', {
                id: user.id,
                operation: 'status',
                expected_status: 1,
            }, 'Bạn có chắc chắn muốn khóa tài khoản ' + user.email + '?');
        },
        // Gửi yêu cầu mở khóa tài khoản.
        unlockUser(user) {
            return this.sendUserRequest('POST', {
                id: user.id,
                operation: 'status',
                expected_status: 2,
            }, 'Mở khóa tài khoản ' + user.email + '?');
        },
        // Gửi yêu cầu xóa tài khoản.
        deleteUser(user) {
            return this.sendUserRequest('DELETE', { id: user.id },
                'Bạn có chắc chắn muốn xóa tài khoản ' + user.email + '?');
        },
        // Gửi yêu cầu cấp lại mật khẩu qua email.
        resetPassword(user) {
            return this.sendUserRequest('POST', {
                id: user.id,
                operation: 'reset_password',
            }, 'Cấp lại mật khẩu cho ' + user.email + '? Mật khẩu mới sẽ được gửi qua email.');
        },
        // Xác nhận, gửi API và tải lại danh sách sau thao tác.
        sendUserRequest(method, body, confirmation) {
            if (this.acting || this.loading) {
                return;
            }
            this.pendingMethod = method;
            this.pendingBody = body;
            this.confirmation = confirmation;
        },
        // Xác nhận và thực hiện thao tác quản trị.
        async confirmUserRequest() {
            const method = this.pendingMethod;
            const body = this.pendingBody;
            this.confirmation = '';
            this.acting = true;
            this.message = '';
            this.isError = false;
            try {
                const result = await request('users', { method, body });
                this.message = result.message;
                await this.load(this.pagination.page);
            } catch (error) {
                this.message = error.message;
                this.isError = true;
            } finally {
                this.acting = false;
            }
        },
    },
};
