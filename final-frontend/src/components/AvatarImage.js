const AvatarImage = {
    props: {
        name: { type: String, default: '' },
        alt: { type: String, default: 'Ảnh đại diện' },
    },
    methods: { avatarUrl },
    template: '#avatar-image-template',
};
