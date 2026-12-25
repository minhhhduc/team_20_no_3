const CustomerSearchView = {
    components: { FeedbackMessage, PaginationBar },
    template: '#customer-search-view-template',
    // Khởi tạo bộ lọc, phân trang và trạng thái danh sách.
    data() {
        const filters = { q: '', type: '', created_from: '', created_to: '', needs_care: false, per_page: 10 };
        return {
            filters,
            // Bộ lọc đã bấm tìm, dùng khi chuyển trang.
            applied: { ...filters, needs_care: '0' },
            items: [],
            pagination: { page: 1, per_page: 10, total: 0, total_pages: 1 },
            summary: { order_count: 0, revenue: 0 },
            types: { 1: 'Tiềm năng', 2: 'Khách hàng' },
            loading: false,
            message: '',
        };
    },
    // Tải danh sách khách khi mở trang.
    mounted() {
        this.load();
    },
    methods: {
        // Tải một trang khách hàng theo bộ lọc đã áp dụng.
        async load(page = 1) {
            this.loading = true;
            this.message = '';
            try {
                const { data } = await request('customers', { query: { ...this.applied, page } });
                this.items = data.items;
                this.pagination = data.pagination;
                this.summary = data.summary;
                if (page > data.pagination.total_pages) {
                    await this.load(data.pagination.total_pages);
                }
            } catch (error) {
                this.items = [];
                this.pagination = { page: 1, per_page: this.applied.per_page, total: 0, total_pages: 1 };
                this.summary = { order_count: 0, revenue: 0 };
                this.message = error.message;
            } finally {
                this.loading = false;
            }
        },
        // Áp dụng bộ lọc và quay về trang đầu.
        async search() {
            if (this.loading) {
                return;
            }
            this.applied = { ...this.filters, needs_care: this.filters.needs_care ? '1' : '0' };
            await this.load(1);
        },
        // Xóa bộ lọc và tải lại danh sách.
        async reset() {
            Object.assign(this.filters, { q: '', type: '', created_from: '', created_to: '', needs_care: false });
            await this.search();
        },
        // Định dạng số tiền VND.
        formatMoney(value) {
            return value.toLocaleString('vi-VN') + ' đ';
        },
        // Đổi YYYY-MM-DD HH:mm:ss sang dd/mm/yyyy.
        formatDate(value) {
            return value ? value.slice(0, 10).split('-').reverse().join('/') : '—';
        },
    },
};
