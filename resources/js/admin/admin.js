// Screens of DigiFusion: install or activate a recommended plugin, the bar that saves, secrets shown on demand.
(function () {
	'use strict';

	const vars = window.digifusionVars || { strings: {} };

	const post = (action, plugin) => {
		const body = new FormData();
		body.append('action', action);
		body.append('plugin', plugin);
		body.append('nonce', vars.nonce);
		return fetch(vars.ajax_url, { method: 'POST', body, credentials: 'same-origin' }).then((response) => response.json());
	};

	// Install or activate: the row shows the new state, a failure shows its reason under the list.
	const initPlugins = () => {
		document.addEventListener('click', (event) => {
			const button = event.target.closest('[data-plugin-action]');
			if (!button) {
				return;
			}
			const row = button.closest('li');
			const state = row.querySelector('[data-plugin-state]');
			const message = button.closest('section').querySelector('[data-plugin-message]');
			const install = 'install' === button.dataset.pluginAction;
			const label = button.textContent;

			button.disabled = true;
			button.textContent = install ? vars.strings.installing : vars.strings.activating;
			message.hidden = true;

			post(install ? 'digifusion_install_plugin' : 'digifusion_activate_plugin', button.dataset.plugin)
				.then((result) => {
					if (!result.success) {
						throw new Error(typeof result.data === 'string' ? result.data : vars.strings.error);
					}
					state.textContent = vars.strings.active;
					button.remove();
				})
				.catch((error) => {
					message.textContent = error.message || vars.strings.error;
					message.hidden = false;
					button.disabled = false;
					button.textContent = label;
				});
		});
	};

	// The save button stays grey until something changes, and leaving with changes asks first.
	const initForms = () => {
		document.querySelectorAll('form[data-digifusion-form]').forEach((form) => {
			const button = form.querySelector('.digifusion-form-actions [type="submit"]');
			const status = form.querySelector('.digifusion-save-status');
			let dirty = false;

			if (!button) {
				return;
			}
			button.disabled = true;

			const changed = () => {
				if (dirty) {
					return;
				}
				dirty = true;
				button.disabled = false;
				if (status) {
					status.textContent = vars.strings.unsaved || '';
				}
			};
			form.addEventListener('input', changed);
			form.addEventListener('change', changed);
			form.addEventListener('submit', () => {
				dirty = false;
			});
			window.addEventListener('beforeunload', (event) => {
				if (dirty) {
					event.preventDefault();
					event.returnValue = '';
				}
			});
		});
	};

	// A secret field opens hidden; its button shows or hides it.
	const initSecrets = () => {
		document.addEventListener('click', (event) => {
			const button = event.target.closest('[data-show-secret]');
			if (!button) {
				return;
			}
			const input = document.getElementById(button.dataset.showSecret);
			if (!input) {
				return;
			}
			const show = 'password' === input.type;
			input.type = show ? 'text' : 'password';
			button.textContent = show ? button.dataset.labelHide : button.dataset.labelShow;
			button.setAttribute('aria-pressed', show ? 'true' : 'false');
		});
	};

	// A row with data-show-when follows the value of the field it names.
	const initConditions = () => {
		const rows = document.querySelectorAll('[data-show-when]');
		const update = () => {
			rows.forEach((row) => {
				const field = document.querySelector(`[name="${row.dataset.showWhen}"]:checked, select[name="${row.dataset.showWhen}"]`);
				const value = field ? field.value : '';
				row.hidden = row.dataset.showValue ? value !== row.dataset.showValue : !field;
			});
		};
		if (rows.length) {
			document.addEventListener('change', update);
			update();
		}
	};

	const init = () => {
		initPlugins();
		initForms();
		initSecrets();
		initConditions();
	};

	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
