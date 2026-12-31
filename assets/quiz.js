/**
 * WooCommerce Quiz Funnel front end.
 * Vanilla JS, no jQuery. Scoring happens on the server: this script only
 * sends the chosen answer indexes (plus optional email) to admin-ajax.
 */
(function () {
	'use strict';

	var data = window.wqfData || {};
	var i18n = data.i18n || {};

	function el(tag, className, text) {
		var node = document.createElement(tag);
		if (className) {
			node.className = className;
		}
		if (text) {
			node.textContent = text;
		}
		return node;
	}

	function initQuiz(root) {
		var config;
		try {
			config = JSON.parse(root.getAttribute('data-wqf') || '{}');
		} catch (e) {
			return;
		}
		var questions = config.questions || [];
		if (!questions.length) {
			return;
		}

		var body = root.querySelector('.wqf-body');
		var live = root.querySelector('.wqf-live');
		var answers = new Array(questions.length).fill(null);
		var step = -1; // -1 intro, 0..n-1 questions, n email (optional), n+1 results.

		function announce(message) {
			live.textContent = message;
		}

		function totalSteps() {
			return questions.length + (config.emailCapture ? 1 : 0);
		}

		function progress(current) {
			var wrap = el('div', 'wqf-progress');
			var bar = el('div', 'wqf-progress-bar');
			var pct = Math.round(((current + 1) / totalSteps()) * 100);
			bar.style.width = pct + '%';
			wrap.setAttribute('role', 'progressbar');
			wrap.setAttribute('aria-valuemin', '0');
			wrap.setAttribute('aria-valuemax', '100');
			wrap.setAttribute('aria-valuenow', String(pct));
			wrap.appendChild(bar);
			return wrap;
		}

		function navButtons(onBack, onNext, nextLabel, nextDisabled) {
			var nav = el('div', 'wqf-nav');
			if (onBack) {
				var back = el('button', 'wqf-btn wqf-btn-ghost', i18n.back || 'Back');
				back.type = 'button';
				back.addEventListener('click', onBack);
				nav.appendChild(back);
			}
			var next = el('button', 'wqf-btn wqf-btn-primary', nextLabel);
			next.type = 'button';
			next.disabled = !!nextDisabled;
			next.addEventListener('click', onNext);
			nav.appendChild(next);
			return { nav: nav, next: next };
		}

		function renderIntro() {
			step = -1;
			body.innerHTML = '';
			var start = el('button', 'wqf-btn wqf-btn-primary wqf-btn-large', config.startText || 'Start the quiz');
			start.type = 'button';
			start.addEventListener('click', function () {
				renderQuestion(0);
			});
			body.appendChild(start);
		}

		function renderQuestion(index) {
			step = index;
			var question = questions[index];
			body.innerHTML = '';
			body.appendChild(progress(index));

			var stepLabel = (i18n.stepOf || 'Step %1$d of %2$d')
				.replace('%1$d', String(index + 1))
				.replace('%2$d', String(totalSteps()));
			body.appendChild(el('p', 'wqf-step-label', stepLabel));

			var heading = el('h3', 'wqf-question', question.text);
			heading.tabIndex = -1;
			body.appendChild(heading);
			announce(stepLabel + ': ' + question.text);

			var list = el('div', 'wqf-answers');
			list.setAttribute('role', 'radiogroup');
			list.setAttribute('aria-label', question.text);

			var isLast = index === questions.length - 1;
			var nextLabel = isLast && !config.emailCapture ? (i18n.seeResults || 'See my matches') : (i18n.next || 'Next');
			var controls = navButtons(
				index > 0 ? function () { renderQuestion(index - 1); } : renderIntro,
				function () {
					if (answers[index] === null) {
						return;
					}
					if (isLast) {
						if (config.emailCapture) {
							renderEmail();
						} else {
							submit('', false);
						}
					} else {
						renderQuestion(index + 1);
					}
				},
				nextLabel,
				answers[index] === null
			);

			question.answers.forEach(function (label, aIndex) {
				var option = el('button', 'wqf-answer', label);
				option.type = 'button';
				option.setAttribute('role', 'radio');
				var selected = answers[index] === aIndex;
				option.setAttribute('aria-checked', selected ? 'true' : 'false');
				if (selected) {
					option.classList.add('is-selected');
				}
				option.addEventListener('click', function () {
					answers[index] = aIndex;
					list.querySelectorAll('.wqf-answer').forEach(function (node) {
						node.classList.remove('is-selected');
						node.setAttribute('aria-checked', 'false');
					});
					option.classList.add('is-selected');
					option.setAttribute('aria-checked', 'true');
					controls.next.disabled = false;
				});
				list.appendChild(option);
			});

			body.appendChild(list);
			body.appendChild(controls.nav);
			heading.focus({ preventScroll: true });
		}

		function renderEmail() {
			step = questions.length;
			body.innerHTML = '';
			body.appendChild(progress(step));
			var heading = el('h3', 'wqf-question', i18n.emailTitle || 'Where should we send your results?');
			heading.tabIndex = -1;
			body.appendChild(heading);
			announce(heading.textContent);

			var idSuffix = Math.random().toString(36).slice(2, 8);
			var label = el('label', 'wqf-label', i18n.emailLabel || 'Email address');
			label.htmlFor = 'wqf-email-' + idSuffix;
			var input = el('input', 'wqf-input');
			input.type = 'email';
			input.id = label.htmlFor;
			input.autocomplete = 'email';
			input.placeholder = 'you@example.com';

			var consentWrap = el('label', 'wqf-consent');
			var consent = document.createElement('input');
			consent.type = 'checkbox';
			consentWrap.appendChild(consent);
			consentWrap.appendChild(document.createTextNode(' ' + (i18n.consent || '')));

			var error = el('p', 'wqf-error');
			error.setAttribute('role', 'alert');

			var controls = navButtons(
				function () { renderQuestion(questions.length - 1); },
				function () {
					var email = input.value.trim();
					if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !consent.checked) {
						error.textContent = i18n.emailError || 'Please enter a valid email address and tick the consent box, or skip.';
						return;
					}
					submit(email, true);
				},
				i18n.seeResults || 'See my matches',
				false
			);

			var skip = el('button', 'wqf-skip', i18n.skip || 'Skip and see results');
			skip.type = 'button';
			skip.addEventListener('click', function () {
				submit('', false);
			});

			body.appendChild(label);
			body.appendChild(input);
			body.appendChild(consentWrap);
			body.appendChild(error);
			body.appendChild(controls.nav);
			body.appendChild(skip);
			heading.focus({ preventScroll: true });
		}

		function submit(email, consent) {
			body.innerHTML = '';
			body.appendChild(el('p', 'wqf-loading', i18n.loading || 'Finding your matches...'));
			announce(i18n.loading || 'Finding your matches...');

			var form = new FormData();
			form.append('action', 'wqf_submit');
			form.append('nonce', data.nonce || '');
			form.append('answers', JSON.stringify(answers));
			if (email) {
				form.append('email', email);
				form.append('consent', consent ? '1' : '0');
			}

			fetch(data.ajaxUrl, { method: 'POST', body: form, credentials: 'same-origin' })
				.then(function (response) {
					return response.json();
				})
				.then(function (payload) {
					if (!payload || !payload.success) {
						throw new Error('bad response');
					}
					renderResults(payload.data.products || []);
				})
				.catch(function () {
					body.innerHTML = '';
					body.appendChild(el('p', 'wqf-error', i18n.error || 'Something went wrong. Please try again.'));
					var retry = el('button', 'wqf-btn wqf-btn-primary', i18n.restart || 'Retake the quiz');
					retry.type = 'button';
					retry.addEventListener('click', renderIntro);
					body.appendChild(retry);
				});
		}

		function renderResults(products) {
			body.innerHTML = '';
			var heading = el('h3', 'wqf-question', config.resultsHeading || 'Your matches');
			heading.tabIndex = -1;
			body.appendChild(heading);
			announce(heading.textContent);

			if (!products.length) {
				body.appendChild(el('p', 'wqf-empty', i18n.noProducts || 'No matching products are in stock right now.'));
			} else {
				var grid = el('div', 'wqf-grid');
				products.forEach(function (product) {
					var card = el('article', 'wqf-card');
					if (product.imageUrl) {
						var img = document.createElement('img');
						img.src = product.imageUrl;
						img.alt = product.name || '';
						img.loading = 'lazy';
						var imgLink = el('a', 'wqf-card-image');
						imgLink.href = product.permalink;
						imgLink.appendChild(img);
						card.appendChild(imgLink);
					}
					var title = el('h4', 'wqf-card-title');
					var titleLink = el('a', '', product.name);
					titleLink.href = product.permalink;
					title.appendChild(titleLink);
					card.appendChild(title);
					if (product.priceHtml) {
						var price = el('p', 'wqf-card-price');
						// Price HTML comes from WooCommerce and is sanitised server-side.
						price.innerHTML = product.priceHtml;
						card.appendChild(price);
					}
					var cta = el('a', 'wqf-btn wqf-btn-primary wqf-card-cta', product.addToCartText || i18n.addToCart || 'Add to cart');
					cta.href = product.addToCartUrl || product.permalink;
					if (!product.addToCartUrl) {
						cta.textContent = i18n.viewProduct || 'View product';
					}
					card.appendChild(cta);
					grid.appendChild(card);
				});
				body.appendChild(grid);
			}

			var restart = el('button', 'wqf-skip', i18n.restart || 'Retake the quiz');
			restart.type = 'button';
			restart.addEventListener('click', function () {
				answers = new Array(questions.length).fill(null);
				renderIntro();
			});
			body.appendChild(restart);
			heading.focus({ preventScroll: true });
		}

		renderIntro();
	}

	function initAll() {
		document.querySelectorAll('.wqf[data-wqf]').forEach(initQuiz);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
