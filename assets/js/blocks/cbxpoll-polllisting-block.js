'use strict';

(function (blocks, element, components, editor, ServerSideRender, blockEditor) {
    var el                = element.createElement,
        registerBlockType = blocks.registerBlockType,

        //InspectorControls = editor.InspectorControls,
        InspectorControls = blockEditor.InspectorControls,
        //ServerSideRender  = components.ServerSideRender,

        RangeControl      = components.RangeControl,
        Panel             = components.Panel,
        PanelBody         = components.PanelBody,
        PanelRow          = components.PanelRow,
        TextControl       = components.TextControl,
        //NumberControl = components.NumberControl,
        TextareaControl   = components.TextareaControl,
        CheckboxControl   = components.CheckboxControl,
        RadioControl      = components.RadioControl,
        SelectControl     = components.SelectControl,
        ToggleControl     = components.ToggleControl,
        //ColorPicker = components.ColorPalette,
        //ColorPicker = components.ColorPicker,
        //ColorPicker = components.ColorIndicator,
        PanelColorPicker  = editor.PanelColorSettings,
        DateTimePicker    = components.DateTimePicker,
        HorizontalRule    = components.HorizontalRule,
        ExternalLink      = components.ExternalLink;

    //var MediaUpload = wp.editor.MediaUpload;

    //https://www.flaticon.com/free-icon/poll_1246239?term=polling&page=1&position=80
    var iconEl = el('svg', {width: 24, height: 24, viewBox: '0 0 24 24'},
        // outer frame
        el('path', {d: 'M 3.75 0 L 20.25 0 A 1.875 1.875 0 0 1 22.125 1.875 L 22.125 22.125 A 1.875 1.875 0 0 1 20.25 24 L 3.75 24 A 1.875 1.875 0 0 1 1.875 22.125 L 1.875 1.875 A 1.875 1.875 0 0 1 3.75 0 Z M 3.75 0.75 A 1.125 1.125 0 0 0 2.625 1.875 L 2.625 22.125 A 1.125 1.125 0 0 0 3.75 23.25 L 20.25 23.25 A 1.125 1.125 0 0 0 21.375 22.125 L 21.375 1.875 A 1.125 1.125 0 0 0 20.25 0.75 Z'}),
        // option circles
        el('path', {d: 'M 4.425 5.1 A 2.7 2.7 0 1 1 9.825 5.1 A 2.7 2.7 0 1 1 4.425 5.1 Z M 5.175 5.1 A 1.95 1.95 0 1 0 9.075 5.1 A 1.95 1.95 0 1 0 5.175 5.1 Z M 4.425 12 A 2.7 2.7 0 1 1 9.825 12 A 2.7 2.7 0 1 1 4.425 12 Z M 5.175 12 A 1.95 1.95 0 1 0 9.075 12 A 1.95 1.95 0 1 0 5.175 12 Z M 4.425 18.75 A 2.7 2.7 0 1 1 9.825 18.75 A 2.7 2.7 0 1 1 4.425 18.75 Z M 5.175 18.75 A 1.95 1.95 0 1 0 9.075 18.75 A 1.95 1.95 0 1 0 5.175 18.75 Z'}),
        // check mark
        el('path', {d: 'M 5.735 11.89 L 7.14 13.295 L 10.629 9.4 L 10.071 8.9 L 7.11 12.205 L 6.265 11.36 Z'}),
        // text lines
        el('path', {d: 'M 11.25 3 L 19.5 3 L 19.5 3.75 L 11.25 3.75 Z M 11.25 4.725 L 17.625 4.725 L 17.625 5.475 L 11.25 5.475 Z M 11.25 6.75 L 18.75 6.75 L 18.75 7.5 L 11.25 7.5 Z M 11.25 9.75 L 19.5 9.75 L 19.5 10.5 L 11.25 10.5 Z M 11.25 11.625 L 17.25 11.625 L 17.25 12.375 L 11.25 12.375 Z M 11.25 13.5 L 18.75 13.5 L 18.75 14.25 L 11.25 14.25 Z M 11.25 16.65 L 19.5 16.65 L 19.5 17.4 L 11.25 17.4 Z M 11.25 18.675 L 17.625 18.675 L 17.625 19.425 L 11.25 19.425 Z M 11.25 20.25 L 18.75 20.25 L 18.75 21 L 11.25 21 Z'})
    );

    registerBlockType('codeboxr/cbxpoll-listing', {
        title: cbxpoll_polllisting_block.block_title,
        icon: iconEl,
        category: cbxpoll_polllisting_block.block_category,

        /*
         * In most other blocks, you'd see an 'attributes' property being defined here.
         * We've defined attributes in the PHP, that information is automatically sent
         * to the block editor, so we don't need to redefine it here.
         */
        edit: function (props) {


            return [
                /*
                 * The ServerSideRender element uses the REST API to automatically call
                 * php_block_render() in your PHP code whenever it needs to get an updated
                 * view of the block.
                 */
                el(ServerSideRender, {
                    block: 'codeboxr/cbxpoll-listing',
                    attributes: props.attributes,
                }),

                el(InspectorControls, {},
                    // 1st Panel – Form Settings
                    el(PanelBody, {title: cbxpoll_polllisting_block.general_settings.heading, initialOpen: true},
                        el(TextControl, {
                            label   : cbxpoll_polllisting_block.general_settings.per_page_label,
                            onChange: (value) => {
                                props.setAttributes({
                                    per_page: Number(value)
                                });
                            },
                            value   : props.attributes.per_page
                        }),
                        el(SelectControl,
                            {
                                label: cbxpoll_polllisting_block.general_settings.chart_type_label,
                                options: cbxpoll_polllisting_block.general_settings.chart_type_options,
                                onChange: (value) => {
                                    props.setAttributes({chart_type: value});
                                },
                                value: props.attributes.chart_type,
                            }
                        ),
                        el(SelectControl,
                            {
                                label: cbxpoll_polllisting_block.general_settings.description_label,
                                options: cbxpoll_polllisting_block.general_settings.description_options,
                                onChange: (value) => {
                                    props.setAttributes({description: Number(value)});
                                },
                                value: props.attributes.description,
                            }
                        ),
                        el(SelectControl,
                            {
                                label: cbxpoll_polllisting_block.general_settings.grid_label,
                                options: cbxpoll_polllisting_block.general_settings.grid_options,
                                onChange: (value) => {
                                    props.setAttributes({grid: Number(value)});
                                },
                                value: props.attributes.grid
                            },
                        ),
                        el(TextControl, {
                            label   : cbxpoll_polllisting_block.general_settings.user_id_label,
                            onChange: (value) => {
                                props.setAttributes({
                                    user_id: value
                                });
                            },
                            value   : props.attributes.user_id
                        })
                    ),
                ),

            ];
        },
        // We're going to be rendering in PHP, so save() can just return null.
        save: function () {
            return null;
        }
    });
}(
    window.wp.blocks,
    window.wp.element,
    window.wp.components,
    window.wp.editor,
    window.wp.serverSideRender,
    window.wp.blockEditor
));