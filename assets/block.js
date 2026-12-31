/**
 * Editor side of the Quiz Funnel block.
 * The quiz itself is rendered on the server (render_callback in PHP),
 * so the editor shows a simple placeholder with setup guidance.
 */
(function (blocks, element, i18n) {
	'use strict';
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType('woo-quiz-funnel/quiz', {
		edit: function () {
			return el(
				'div',
				{
					style: {
						border: '2px dashed #7a1738',
						borderRadius: '12px',
						padding: '24px',
						textAlign: 'center',
						color: '#1d1d1f'
					}
				},
				el('strong', null, __('Quiz Funnel', 'woo-quiz-funnel')),
				el(
					'p',
					{ style: { margin: '8px 0 0', color: '#6b6b70' } },
					__(
						'The product-finder quiz will appear here. Set up questions in WooCommerce > Quiz Funnel.',
						'woo-quiz-funnel'
					)
				)
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp.blocks, window.wp.element, window.wp.i18n);
