/* خرازی آس — اسکریپت پنل مدیریت قالب (زبانه‌ها، انتخاب تصویر، رنگ) */
(() => {
	'use strict';

	const KEY = 'khas-panel-tab';

	/* ---------- زبانه‌ها ---------- */
	const tabs = document.querySelectorAll('.khas-tab-btn');
	const panels = document.querySelectorAll('.khas-tab-panel');
	const activate = id => {
		let found = false;
		tabs.forEach(t => {
			const on = t.dataset.tab === id;
			t.classList.toggle('is-active', on);
			if (on) { t.setAttribute('aria-current', 'true'); found = true; }
			else t.removeAttribute('aria-current');
		});
		panels.forEach(p => { p.hidden = p.dataset.tab !== id; });
		if (!found && tabs.length) {
			tabs[0].classList.add('is-active');
			tabs[0].setAttribute('aria-current', 'true');
			panels.forEach(p => { p.hidden = p.dataset.tab !== tabs[0].dataset.tab; });
		}
	};
	tabs.forEach(t => t.addEventListener('click', () => {
		activate(t.dataset.tab);
		try { sessionStorage.setItem(KEY, t.dataset.tab); } catch (e) {}
	}));
	/* بازیابی آخرین زبانه (پس از ذخیره، صفحه دوباره باز می‌شود) */
	(() => {
		let last = '';
		try { last = sessionStorage.getItem(KEY) || ''; } catch (e) {}
		if (last && document.querySelector('.khas-tab-panel[data-tab="' + last + '"]')) activate(last);
	})();

	/* ---------- انتخاب تصویر از رسانه‌های وردپرس ---------- */
	const openFrame = () => {
		const state = wp.media({ title: 'انتخاب تصویر', button: { text: 'انتخاب' }, library: { type: 'image' }, multiple: false });
		return state;
	};
	document.querySelectorAll('.khas-media').forEach(box => {
		const input = box.querySelector('input[type="hidden"]');
		const preview = box.querySelector('.khas-media-preview');
		const removeBtn = box.querySelector('.khas-media-remove');
		let frame = null;
		box.querySelector('.khas-media-select').addEventListener('click', () => {
			if (!window.wp || !wp.media) return;
			if (!frame) {
				frame = openFrame();
				frame.on('select', () => {
					const att = frame.state().get('selection').first();
					if (!att) return;
					const url = att.get('sizes') && att.get('sizes').large ? att.get('sizes').large.url : att.get('url');
					input.value = url;
					preview.classList.remove('is-empty');
					preview.innerHTML = '';
					const img = document.createElement('img');
					img.src = url; img.alt = '';
					preview.append(img);
					if (removeBtn) removeBtn.style.display = '';
				});
			}
			frame.open();
		});
		if (removeBtn) removeBtn.addEventListener('click', () => {
			input.value = '';
			preview.classList.add('is-empty');
			preview.innerHTML = '';
			removeBtn.style.display = 'none';
		});
	});

	/* ---------- همگام‌سازی فیلد رنگ ---------- */
	document.querySelectorAll('input[type="color"][data-colorinput]').forEach(sw => {
		const hex = document.querySelector('input[data-hexfor="' + sw.dataset.colorinput + '"]');
		if (!hex) return;
		sw.addEventListener('input', () => { hex.value = sw.value; });
		hex.addEventListener('input', () => { if (/^#[0-9a-fA-F]{6}$/.test(hex.value.trim())) sw.value = hex.value.trim(); });
	});

	/* ---------- تأیید بازنشانی زبانه ---------- */
	document.querySelectorAll('.khas-reset-btn').forEach(btn => {
		btn.addEventListener('click', e => {
			if (!window.confirm(btn.dataset.confirm)) e.preventDefault();
		});
	});
})();
