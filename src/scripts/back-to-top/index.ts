export function initBackToTop() {
	document.addEventListener('DOMContentLoaded', setBackToTop);
}

/**
 * ページ先頭へ戻るボタンの設定.
 */
function setBackToTop() {
	const button = document.getElementById('back-to-top');
	// ボタンを表示しないページでは何もしない.
	if (!button) {
		return;
	}
	// 正方形設定が有効な場合だけ、縦・横の長い方に寸法をそろえる.
	if (button.classList.contains('is-square')) {
		const { width, height } = button.getBoundingClientRect();
		const size = `${Math.max(width, height)}px`;
		button.style.width = size;
		button.style.height = size;
	}
	button.addEventListener('click', () => {
		window.scroll({
			top: 0,
			behavior: 'smooth',
		});
	});
}
