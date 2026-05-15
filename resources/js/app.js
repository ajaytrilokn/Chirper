import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
  const btn = document.querySelector('.btn-chirp');
  const textarea = document.querySelector('.chirp-textarea');
  const container = document.querySelector('.container');

  if (!btn || !textarea || !container) {
    return;
  }

  btn.addEventListener('click', () => {
    const text = textarea.value.trim();
    if (!text) {
      return;
    }

    const post = document.createElement('div');
    post.className = 'post-item mt-3';
    post.innerHTML = `
      <div class="avatar">You</div>
      <div>
        <div>
          <span class="post-author">You</span>
          <span class="post-time">· just now</span>
        </div>
        <p class="post-content">${text
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')}</p>
      </div>
    `;

    container.appendChild(post);
    textarea.value = '';
  });
});
