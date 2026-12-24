const PaginationBar = {
    props: { pagination: Object, disabled: Boolean },
    emits: ['change'],
    template: '#pagination-bar-template',
};
