document.addEventListener('alpine:init', () => {
    const updateInput = (el, transformFn) => {
        const rawValue = el.value;
        const cursorPosition = el.selectionStart;

        const formatted = transformFn(rawValue);

        if (rawValue !== formatted) {
            const lengthDiff = rawValue.length - formatted.length;

            el.value = formatted;

            if (el === document.activeElement) {
                const newPosition = Math.max(0, cursorPosition - lengthDiff);
                el.setSelectionRange(newPosition, newPosition);
            }
        }
    };

    Alpine.directive('uppercase', (el, {}, { cleanup }) => {
        const controller = new AbortController();
        cleanup(() => controller.abort());

        el.addEventListener(
            'input',
            () => {
                updateInput(el, (value) => value.toUpperCase());
            },
            { capture: true, signal: controller.signal },
        );

        updateInput(el, (value) => value.toUpperCase());
    }).before('model');

    Alpine.directive('ucfirst', (el, {}, { cleanup }) => {
        const controller = new AbortController();
        cleanup(() => controller.abort());

        const capitalize = (value) => value.charAt(0).toUpperCase() + value.slice(1);

        el.addEventListener(
            'input',
            () => {
                updateInput(el, capitalize);
            },
            { capture: true, signal: controller.signal },
        );

        updateInput(el, capitalize);
    }).before('model');

    Alpine.directive('numeric', (el, { expression, modifiers }, { evaluate, cleanup }) => {
        const decimalLimit = evaluate(expression);
        const useFill = modifiers.includes('fill');

        const controller = new AbortController();

        cleanup(() => controller.abort());

        const formatValue = (value) => {
            value = value.replace(',', '.').replace(/[^0-9.]/g, '');

            if (decimalLimit === 0) return value.replace(/\./g, '');

            let [int, ...dec] = value.split('.');
            let joinedDec = dec.join('');

            if (value.includes('.')) {
                let result = `${int}.${joinedDec.slice(0, decimalLimit)}`;

                return result === '.' ? '' : result;
            }

            return int;
        };

        const fillDecimals = (value) => {
            if (decimalLimit <= 0 || !value || !useFill) return value;

            let [int, dec = ''] = value.split('.');

            return `${int}.${dec.padEnd(decimalLimit, '0')}`;
        };

        el.addEventListener(
            'input',
            () => {
                updateInput(el, formatValue);
            },
            { signal: controller.signal, capture: true },
        );

        if (useFill) {
            el.addEventListener(
                'blur',
                () => {
                    const filled = fillDecimals(formatValue(el.value));

                    if (el.value !== filled) {
                        el.value = filled;
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                },
                { signal: controller.signal },
            );
        }

        el.value = useFill ? fillDecimals(formatValue(el.value)) : formatValue(el.value);
    }).before('model');
});
