/* Editor preview for the Vectra Group category block (rendered by PHP). */
(function (wp) {
	var el = wp.element.createElement;
	wp.blocks.registerBlockType('vectra-group/categories', {
		edit: function (props) {
			return el('div', wp.blockEditor.useBlockProps(), el(wp.serverSideRender, { block: 'vectra-group/categories', attributes: props.attributes }));
		},
		save: function () { return null; }
	});
})(window.wp);
