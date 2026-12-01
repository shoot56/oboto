document.addEventListener('DOMContentLoaded', () => {
	const formatNumber = (value) => String(Math.round(value * 100) / 100);

	const formatPrice = (value, currency) => {
		const hasCents = Math.abs(value - Math.round(value)) > 0.001;

		return currency + value.toLocaleString('en-US', {
			minimumFractionDigits: hasCents ? 2 : 0,
			maximumFractionDigits: 2,
		});
	};

	document.querySelectorAll('[data-pricing-calculator]').forEach((calculator) => {
		let config;

		try {
			config = JSON.parse(calculator.dataset.pricingCalculator);
		} catch (error) {
			return;
		}

		const steppers = config.steppers || {};
		const state = {};

		Object.keys(steppers).forEach((key) => {
			state[key] = steppers[key].min;
		});

		const addedUnits = (key) => (steppers[key] ? state[key] - steppers[key].min : 0);

		const render = () => {
			const addedUsers = addedUnits('users');
			const computeUnits = addedUnits('compute');
			let total = Number(config.basePrice) || 0;

			Object.keys(steppers).forEach((key) => {
				total += addedUnits(key) * steppers[key].price;

				const stepper = calculator.querySelector(`[data-pricing-stepper="${key}"]`);

				if (!stepper) {
					return;
				}

				stepper.querySelector('[data-pricing-value]').textContent = state[key];
				stepper.querySelector('[data-pricing-step="-1"]').disabled = state[key] <= steppers[key].min;
			});

			(config.resources || []).forEach((resource, index) => {
				const row = calculator.querySelector(`[data-pricing-resource="${index}"]`);

				if (!row) {
					return;
				}

				const values = resource.parts
					.map((part) => {
						const amount = Math.round((part.base + part.perUser * addedUsers + part.perUnit * computeUnits) * 100) / 100;

						return amount > 0 ? `${formatNumber(amount)} ${part.unit}`.trim() : '';
					})
					.filter(Boolean);

				const value = values.join(resource.separator ? ` ${resource.separator} ` : ' ');

				row.querySelector('[data-pricing-resource-value]').textContent = value;
				row.hidden = value === '';
			});

			const totalElement = calculator.querySelector('[data-pricing-total]');

			if (totalElement) {
				totalElement.textContent = formatPrice(total, config.currency || '');
			}
		};

		calculator.addEventListener('click', (event) => {
			const button = event.target.closest('[data-pricing-step]');

			if (!button) {
				return;
			}

			const key = button.closest('[data-pricing-stepper]').dataset.pricingStepper;

			if (!steppers[key]) {
				return;
			}

			state[key] = Math.max(steppers[key].min, state[key] + Number(button.dataset.pricingStep));
			render();
		});

		render();
	});
});
