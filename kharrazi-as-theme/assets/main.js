/* خرازی آس — اسکریپت اصلی قالب (بدون وابستگی خارجی) */
(() => {
	'use strict';

	const WISH_KEY = 'khas-wishlist-v1';
	const CMP_KEY = 'khas-compare-v1';
	const WISH_MAX = 24;
	const CMP_MAX = 6;

	/* ---------- ذخیره‌سازی محلی امن ---------- */
	const load = k => { try { const v = JSON.parse(localStorage.getItem(k)); return Array.isArray(v) ? v : []; } catch (e) { return []; } };
	const store = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };
	/* فقط نشانی‌های http/https پذیرفته می‌شوند (جلوگیری از javascript:). پیش‌تر
	 * نشانی‌های دامنه دیگر هم رد می‌شد و تصاویری که از CDN بارگذاری می‌شوند در
	 * علاقه‌مندی، مقایسه و نمایش سریع شکسته نمایش داده می‌شدند. */
	const safeURL = u => { try { const url = new URL(u, location.href); return (url.protocol === 'https:' || url.protocol === 'http:') ? url.href : '#'; } catch (e) { return '#'; } };
	const product = b => ({ id: (b.dataset.id || '').trim(), name: b.dataset.name || '', url: b.dataset.url || '', price: b.dataset.price || '', image: b.dataset.image || '', description: b.dataset.description || '' });
	const valid = p => !!p && p.id !== '' && p.id !== '0';

	/* متن‌ها از تنظیمات پنل می‌آیند (wp_localize_script → khasI18n)؛ اگر
	 * نبودند همان متن فارسی پیش‌فرض استفاده می‌شود تا چیزی نشکند. */
	const T = Object.assign({
		menuLabelOpen: 'باز کردن منو',
		menuLabelClose: 'بستن منو',
		wishlistEmpty: 'فهرست علاقه‌مندی‌ها خالی است.',
		compareEmpty: 'محصولی برای مقایسه انتخاب نشده است.',
		removeWishlist: 'حذف %s از علاقه‌مندی‌ها',
		removeCompare: 'حذف %s از مقایسه',
		compareColProduct: 'محصول',
		compareColImage: 'تصویر',
		compareColPrice: 'قیمت',
		compareColDesc: 'توضیح',
		compareColLink: 'لینک',
		compareColRemove: 'حذف',
		compareViewProduct: 'مشاهده محصول',
		dash: '—'
	}, (typeof window !== 'undefined' && window.khasI18n) ? window.khasI18n : {});
	/* جای‌گذاری %s در الگوی متن مدیریت‌شده */
	const fill = (tpl, value) => String(tpl).replace('%s', value);

	/* ---------- منوی موبایل ---------- */
	const toggle = document.querySelector('.menu-toggle'), nav = document.querySelector('#primary-nav');
	if (toggle && nav) {
		const setMenu = open => {
			toggle.setAttribute('aria-expanded', String(open));
			toggle.setAttribute('aria-label', open ? T.menuLabelClose : T.menuLabelOpen);
			nav.classList.toggle('is-open', open);
		};
		toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
		/* بستن منوی موبایل با Escape یا ضربه بیرون از منو */
		document.addEventListener('keydown', e => {
			if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); toggle.focus(); }
		});
		document.addEventListener('click', e => {
			if (nav.classList.contains('is-open') && !nav.contains(e.target) && !toggle.contains(e.target)) setMenu(false);
		});
		/* زیرمنو در صفحه‌های لمسی: نخستین ضربه زیرمنو را باز می‌کند */
		nav.querySelectorAll('li > .sub-menu').forEach(menu => {
			const link = menu.parentElement.querySelector(':scope > a');
			if (!link) return;
			menu.parentElement.classList.add('khas-has-sub');
			link.addEventListener('click', e => {
				if (!window.matchMedia('(max-width: 768px)').matches) return;
				if (!menu.parentElement.classList.contains('is-open')) {
					e.preventDefault();
					menu.parentElement.classList.add('is-open');
				}
			});
		});
	}

	/* ---------- فیلتر فروشگاه در موبایل ---------- */
	const filter = document.querySelector('.filter-toggle'), side = document.querySelector('#shop-filters');
	if (filter && side) filter.addEventListener('click', () => {
		const open = filter.getAttribute('aria-expanded') === 'true';
		filter.setAttribute('aria-expanded', String(!open));
		side.classList.toggle('is-open', !open);
	});

	/* فیلدهای خالی فیلتر قیمت ارسال نشوند (ووکامرس max_price خالی را ۰ می‌گیرد). */
	document.querySelectorAll('form.price-filter').forEach(f => f.addEventListener('submit', () => {
		f.querySelectorAll('input[name="min_price"],input[name="max_price"]').forEach(i => { if (i.value.trim() === '') i.disabled = true; });
	}));

	/* ---------- گفتگوها (dialog) ---------- */
	const show = el => {
		if (el.showModal) { if (!el.open) el.showModal(); }
		else el.setAttribute('open', '');
		document.documentElement.classList.add('khas-modal');
	};
	const unlock = () => { if (!document.querySelector('dialog[open]')) document.documentElement.classList.remove('khas-modal'); };
	/* در مرورگرهای بدون showModal رویداد close رخ نمی‌دهد؛ قفل اسکرول صفحه
	 * باید اینجا هم برداشته شود وگرنه صفحه دیگر اسکرول نمی‌شد. */
	const hide = el => { if (el.close) el.close(); else { el.removeAttribute('open'); unlock(); } };
	document.querySelectorAll('dialog').forEach(d => {
		d.addEventListener('close', unlock);
		/* بستن با کلیک روی پس‌زمینه تیره بیرون از کادر */
		d.addEventListener('click', e => {
			if (e.target !== d) return;
			const r = d.getBoundingClientRect();
			if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) hide(d);
		});
	});

	/* ---------- همگام‌سازی وضعیت دکمه‌ها و شمارنده‌ها ---------- */
	const sync = () => {
		document.querySelectorAll('.save-product,.compare-product').forEach(b => {
			const compare = b.classList.contains('compare-product');
			const active = load(compare ? CMP_KEY : WISH_KEY).some(x => x.id === b.dataset.id);
			b.setAttribute('aria-pressed', String(active));
			b.classList.toggle('is-selected', active);
		});
		document.querySelectorAll('.tool-count').forEach(badge => {
			const n = load(badge.dataset.tool === 'compare' ? CMP_KEY : WISH_KEY).length;
			badge.textContent = String(n);
			badge.hidden = !n;
		});
	};

	/* ---------- فهرست علاقه‌مندی ---------- */
	const renderWishlist = (target, items) => {
		target.replaceChildren();
		if (!items.length) { target.textContent = T.wishlistEmpty; return; }
		items.forEach(item => {
			const row = document.createElement('div');
			row.className = 'saved-item';
			const img = document.createElement('img');
			img.src = safeURL(item.image); img.alt = item.name; img.loading = 'lazy';
			const info = document.createElement('div');
			info.className = 'saved-info';
			const a = document.createElement('a');
			a.textContent = item.name; a.href = safeURL(item.url);
			info.append(a);
			if (item.price) { const p = document.createElement('span'); p.className = 'saved-price'; p.textContent = item.price; info.append(p); }
			const remove = document.createElement('button');
			remove.type = 'button'; remove.textContent = 'حذف'; remove.className = 'remove-saved';
			remove.setAttribute('aria-label', fill(T.removeWishlist, item.name));
			remove.addEventListener('click', () => { store(WISH_KEY, load(WISH_KEY).filter(x => x.id !== item.id)); renderWishlist(target, load(WISH_KEY).filter(valid)); sync(); });
			row.append(img, info, remove);
			target.append(row);
		});
	};

	/* ---------- جدول مقایسه ---------- */
	const renderCompare = (target, items) => {
		target.replaceChildren();
		if (!items.length) { target.textContent = T.compareEmpty; return; }
		const wrap = document.createElement('div');
		wrap.className = 'compare-table-wrap';
		const table = document.createElement('table');
		table.className = 'compare-table';

		const head = document.createElement('thead');
		const hr = document.createElement('tr');
		hr.append(Object.assign(document.createElement('th'), { scope: 'col', textContent: T.compareColProduct }));
		items.forEach(item => { const th = document.createElement('th'); th.scope = 'col'; const a = document.createElement('a'); a.textContent = item.name; a.href = safeURL(item.url); th.append(a); hr.append(th); });
		head.append(hr);

		const body = document.createElement('tbody');
		const addRow = (label, makeCell) => {
			const tr = document.createElement('tr');
			const th = document.createElement('th'); th.scope = 'row'; th.textContent = label;
			tr.append(th);
			items.forEach(item => tr.append(makeCell(item)));
			body.append(tr);
		};
		addRow(T.compareColImage, item => { const td = document.createElement('td'); const img = document.createElement('img'); img.src = safeURL(item.image); img.alt = item.name; img.loading = 'lazy'; td.append(img); return td; });
		addRow(T.compareColPrice, item => { const td = document.createElement('td'); td.className = 'compare-price'; td.textContent = item.price || T.dash; return td; });
		addRow(T.compareColDesc, item => { const td = document.createElement('td'); td.textContent = item.description || T.dash; return td; });
		addRow(T.compareColLink, item => { const td = document.createElement('td'); const a = document.createElement('a'); a.className = 'button'; a.textContent = T.compareViewProduct; a.href = safeURL(item.url); td.append(a); return td; });
		/* حذف هر محصول از خود جدول مقایسه (پیش‌تر فقط از کارت محصول ممکن بود) */
		addRow(T.compareColRemove, item => { const td = document.createElement('td'); const b = document.createElement('button'); b.type = 'button'; b.className = 'remove-saved'; b.textContent = 'حذف'; b.setAttribute('aria-label', fill(T.removeCompare, item.name)); b.addEventListener('click', () => { store(CMP_KEY, load(CMP_KEY).filter(x => x.id !== item.id)); renderCompare(target, load(CMP_KEY).filter(valid)); sync(); }); td.append(b); return td; });

		table.append(head, body);
		wrap.append(table);
		target.append(wrap);
	};

	[['.wishlist-open', '#wishlist-dialog', '#wishlist-list', WISH_KEY, false],
	 ['.compare-open', '#compare-dialog', '#compare-list', CMP_KEY, true]].forEach(([openSel, dsel, lsel, k, compare]) => {
		const btn = document.querySelector(openSel), dialog = document.querySelector(dsel), list = document.querySelector(lsel);
		if (!btn || !dialog || !list) return;
		btn.addEventListener('click', () => {
			const items = load(k).filter(valid);
			if (compare) renderCompare(list, items); else renderWishlist(list, items);
			show(dialog);
		});
	});

	/* ---------- کلیک‌های عمومی: ذخیره، بستن، نمایش سریع ---------- */
	document.addEventListener('click', e => {
		const close = e.target.closest('[data-close]');
		if (close) { const d = document.getElementById(close.dataset.close); if (d) hide(d); return; }

		const save = e.target.closest('.save-product,.compare-product');
		if (save) {
			const k = save.classList.contains('compare-product') ? CMP_KEY : WISH_KEY;
			const max = k === CMP_KEY ? CMP_MAX : WISH_MAX;
			const entry = product(save);
			if (!valid(entry)) return;
			const items = load(k).filter(valid);
			const exists = items.some(x => x.id === entry.id);
			const next = exists ? items.filter(x => x.id !== entry.id) : items.concat([entry]).slice(-max);
			store(k, next);
			sync();
			/* بازخورد کوتاه برای صفحه‌خوان‌ها */
			const live = document.getElementById('khas-live');
			if (live) live.textContent = exists ? 'از فهرست حذف شد' : 'به فهرست افزوده شد';
			return;
		}

		const quick = e.target.closest('.quick-product');
		if (quick) {
			const d = document.querySelector('#quick-dialog'), target = document.querySelector('#quick-content');
			if (!d || !target) return;
			const p = product(quick);
			if (!valid(p)) return;
			target.replaceChildren();
			const img = document.createElement('img');
			img.src = safeURL(p.image); img.alt = p.name; img.loading = 'lazy';
			const title = document.createElement('h3'); title.textContent = p.name;
			const price = document.createElement('p'); price.className = 'quick-price'; price.textContent = p.price;
			const desc = document.createElement('p'); desc.className = 'quick-desc'; desc.textContent = p.description;
			const link = document.createElement('a'); link.className = 'button'; link.href = safeURL(p.url); link.textContent = 'مشاهده و خرید محصول';
			target.append(img, title, price, desc, link);
			show(d);
		}
	});

	sync();
	/* همگام‌سازی پس از بازگشت با دکمه Back (کش مرورگر) و تغییر در زبانه دیگر */
	window.addEventListener('pageshow', e => { if (e.persisted) sync(); });
	window.addEventListener('storage', e => { if (e.key === WISH_KEY || e.key === CMP_KEY) sync(); });
	/* محصولاتی که ووکامرس با AJAX جایگزین می‌کند وضعیت دکمه‌ها را بگیرند */
	window.addEventListener('load', () => { if (window.jQuery) window.jQuery(document.body).on('updated_wc_div wc_fragments_refreshed', sync); });
})();
