const session = Vue.reactive({
    identity: null,
    csrfToken: '',
    loginAt: '',
    ready: false,
    avatarBaseUrl: '',
});
const endpoint = new URL('./final-api/web/api.php', document.baseURI);
// Tạo URL hiển thị avatar từ tên file.
const avatarUrl = name => new URL(session.avatarBaseUrl + encodeURIComponent(name), document.baseURI).href;

// Gọi API và xử lý phản hồi hoặc lỗi.
async function request(action, { method = 'GET', body, query = {} } = {}) {
    const url = new URL(endpoint);
    url.search = new URLSearchParams({ action, ...query });
    const headers = {};
    if (method !== 'GET') {
        headers['X-CSRF-Token'] = session.csrfToken;
    }
    if (body !== undefined && !(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }
    let response;
    let result;
    try {
        response = await fetch(url, { method, headers, body, credentials: 'same-origin' });
        result = await response.json();
    } catch {
        throw new Error('Không kết nối được máy chủ. Vui lòng thử lại.');
    }
    if (result.data?.csrf_token) {
        session.csrfToken = result.data.csrf_token;
    }
    if (result.data?.avatar_base_url) {
        session.avatarBaseUrl = result.data.avatar_base_url;
    }
    if (!response.ok || !result.success) {
        if (response.status === 403 && session.identity) {
            session.identity = null;
            location.hash = 'login';
        }
        const error = new Error(result.message || 'Không thực hiện được yêu cầu.');
        error.status = response.status;
        error.fields = result.errors || {};
        throw error;
    }
    return result;
}

// Đọc phiên đăng nhập và cấu hình công khai từ API.
async function loadSession() {
    try {
        const { data } = await request('session');
        session.identity = data.identity;
        session.loginAt = data.login_at || '';
    } catch (error) {
        if (error.status !== 403) {
            throw error;
        }
        session.identity = null;
        session.loginAt = '';
    }
    session.ready = true;
}

// Đăng xuất và chuyển về màn hình đăng nhập.
async function logout() {
    await request('logout', { method: 'POST', body: {} });
    session.identity = null;
    session.loginAt = '';
    location.hash = 'login';
}
