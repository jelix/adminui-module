
function showToastMessage(title, message, cssClass)
{
    let container = document.querySelector('.toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1090';
        document.body.appendChild(container);
    }
    const toastEl = document.createElement('div');
    toastEl.className = 'toast ' + cssClass;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML = '<div class="toast-body">' + message + '</div>';
    container.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { autohide: true, delay: 5000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', function() { toastEl.remove(); });

}

document.addEventListener('DOMContentLoaded', function () {
    let messages = document.querySelectorAll('.jelix-toast-msg li');
    let timeout = 500;
    if (messages && messages.length) {
        for (let item of messages) {
            window.setTimeout(function() {
                showToastMessage(item.dataset.title, item.innerHTML, item.getAttribute('class'))
            }, timeout);
            timeout += 500;
        }
    }
});
