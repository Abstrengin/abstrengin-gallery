/**
 * Abstrengin Gallery — Gutenberg Block.
 *
 * Lets editors pick from existing galleries created under Abstrengin Gallery > Add New.
 * Shows a live preview in the editor.
 */
(function (blocks, element, components, blockEditor, apiFetch) {
    'use strict';

    var el = element.createElement;
    var useState = element.useState;
    var useEffect = element.useEffect;
    var Fragment = element.Fragment;
    var InspectorControls = blockEditor.InspectorControls;
    var SelectControl = components.SelectControl;
    var PanelBody = components.PanelBody;
    var Placeholder = components.Placeholder;
    var Spinner = components.Spinner;

    var blockIcon = el('svg', { xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 24 24', width: 24, height: 24 },
        el('path', { d: 'M22 16V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2zm-11-4 2.03 2.71L16 11l4 5H8l3-4zM2 6v14c0 1.1.9 2 2 2h14v-2H4V6H2z' })
    );

    blocks.registerBlockType('abstrengin/gallery', {
        title: 'Abstrengin Gallery',
        description: 'Display an image gallery created with Abstrengin Gallery.',
        icon: blockIcon,
        category: 'media',
        keywords: ['gallery', 'images', 'abstrengin'],

        attributes: {
            galleryId: {
                type: 'number',
                default: 0,
            },
        },

        edit: function (props) {
            var galleryId = props.attributes.galleryId;
            var setAttributes = props.setAttributes;

            var _galleries = useState([]);
            var galleries = _galleries[0];
            var setGalleries = _galleries[1];

            var _preview = useState('');
            var preview = _preview[0];
            var setPreview = _preview[1];

            var _loading = useState(false);
            var loading = _loading[0];
            var setLoading = _loading[1];

            // Fetch gallery list.
            useEffect(function () {
                apiFetch({ path: '/abstrengin-gallery/v1/galleries' }).then(function (data) {
                    setGalleries(data || []);
                });
            }, []);

            // Fetch preview when gallery changes.
            useEffect(function () {
                if (!galleryId) {
                    setPreview('');
                    return;
                }
                setLoading(true);
                apiFetch({ path: '/abstrengin-gallery/v1/render/' + galleryId }).then(function (data) {
                    setPreview(data.html || '');
                    setLoading(false);
                }).catch(function () {
                    setPreview('<p>Could not load gallery preview.</p>');
                    setLoading(false);
                });
            }, [galleryId]);

            var options = [{ label: '— Select a Gallery —', value: 0 }];
            galleries.forEach(function (g) {
                options.push({ label: g.title, value: g.id });
            });

            var sidebarControls = el(
                InspectorControls,
                null,
                el(
                    PanelBody,
                    { title: 'Gallery Settings', initialOpen: true },
                    el(SelectControl, {
                        label: 'Gallery',
                        value: galleryId,
                        options: options,
                        onChange: function (val) {
                            setAttributes({ galleryId: parseInt(val, 10) });
                        },
                    })
                )
            );

            if (!galleryId) {
                return el(
                    Fragment,
                    null,
                    sidebarControls,
                    el(
                        Placeholder,
                        { icon: blockIcon, label: 'Abstrengin Gallery' },
                        el(SelectControl, {
                            label: 'Choose a gallery',
                            value: galleryId,
                            options: options,
                            onChange: function (val) {
                                setAttributes({ galleryId: parseInt(val, 10) });
                            },
                        })
                    )
                );
            }

            if (loading) {
                return el(
                    Fragment,
                    null,
                    sidebarControls,
                    el(
                        Placeholder,
                        { icon: blockIcon, label: 'Abstrengin Gallery' },
                        el(Spinner)
                    )
                );
            }

            return el(
                Fragment,
                null,
                sidebarControls,
                el('div', {
                    className: 'abstrengin-gallery-block-preview',
                    dangerouslySetInnerHTML: { __html: preview },
                })
            );
        },

        save: function () {
            // Dynamic block — rendered on the server.
            return null;
        },
    });
})(
    window.wp.blocks,
    window.wp.element,
    window.wp.components,
    window.wp.blockEditor,
    window.wp.apiFetch
);
