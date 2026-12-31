(function (wp) {
  var registerBlockType = wp.blocks.registerBlockType;
  var el = wp.element.createElement;
  var Fragment = wp.element.Fragment;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var useBlockProps = wp.blockEditor.useBlockProps;
  var PanelBody = wp.components.PanelBody;
  var SelectControl = wp.components.SelectControl;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;
  var ToggleControl = wp.components.ToggleControl;
  var __ = wp.i18n.__;

  var regions = (window.oagConciergeBlock && window.oagConciergeBlock.regions) || [
    "flathead-valley",
  ];
  var regionOptions = regions.map(function (slug) {
    return { label: slug, value: slug };
  });

  registerBlockType("our-area-guide/concierge", {
    title: __("Our Area Guide Concierge", "our-area-guide-concierge"),
    icon: "location-alt",
    category: "widgets",
    attributes: {
      region: { type: "string", default: "flathead-valley" },
      town: { type: "string", default: "" },
      partner: { type: "string", default: "" },
      theme: { type: "string", default: "dark" },
      accent: { type: "string", default: "" },
      radius: { type: "number", default: 12 },
      hide: { type: "string", default: "lodging" },
    },
    edit: function (props) {
      var attrs = props.attributes;
      var setAttributes = props.setAttributes;
      // apiVersion 3: wrap the editor preview with useBlockProps for iframe editor compatibility.
      var blockProps = useBlockProps({
        className: "oag-concierge-block-preview",
        style: {
          border: "1px dashed #94a3b8",
          borderRadius: "8px",
          padding: "16px",
          background: "#f8fafc",
        },
      });
      return el(
        Fragment,
        null,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: __("Concierge settings", "our-area-guide-concierge"), initialOpen: true },
            el(SelectControl, {
              label: __("Region", "our-area-guide-concierge"),
              value: attrs.region,
              options: regionOptions,
              onChange: function (value) {
                setAttributes({ region: value });
              },
            }),
            el(
              "p",
              {
                className: "oag-concierge-region-help",
                style: {
                  margin: "0 0 12px",
                  fontSize: "12px",
                  lineHeight: "1.45",
                  color: "#64748b",
                },
              },
              __(
                "New regions roll out in Q1 2027. Don't see yours? ",
                "our-area-guide-concierge"
              ),
              el(
                "a",
                {
                  href: "https://ourareaguide.com/for-hosts/#request-region",
                  target: "_blank",
                  rel: "noopener noreferrer",
                },
                __("Request your region", "our-area-guide-concierge")
              ),
              "."
            ),
            el(TextControl, {
              label: __("Town slug (optional)", "our-area-guide-concierge"),
              value: attrs.town,
              onChange: function (value) {
                setAttributes({ town: value });
              },
              help: __("e.g. kalispell, whitefish", "our-area-guide-concierge"),
            }),
            el(TextControl, {
              label: __("Partner slug", "our-area-guide-concierge"),
              value: attrs.partner,
              onChange: function (value) {
                setAttributes({ partner: value });
              },
              help: __("kebab-case property or company slug", "our-area-guide-concierge"),
            }),
            el(SelectControl, {
              label: __("Theme", "our-area-guide-concierge"),
              value: attrs.theme,
              options: [
                { label: "Dark", value: "dark" },
                { label: "Light", value: "light" },
                { label: "Auto", value: "auto" },
              ],
              onChange: function (value) {
                setAttributes({ theme: value });
              },
            }),
            el(TextControl, {
              label: __("Accent hex (optional)", "our-area-guide-concierge"),
              value: attrs.accent,
              onChange: function (value) {
                setAttributes({ accent: value.replace(/^#/, "") });
              },
              help: __("6-char hex without #, e.g. 2E6F40", "our-area-guide-concierge"),
            }),
            el(RangeControl, {
              label: __("Border radius (px)", "our-area-guide-concierge"),
              value: attrs.radius,
              onChange: function (value) {
                setAttributes({ radius: value });
              },
              min: 0,
              max: 24,
            }),
            el(ToggleControl, {
              label: __("Hide competing lodging", "our-area-guide-concierge"),
              checked: attrs.hide === "lodging" || (typeof attrs.hide === "string" && attrs.hide.indexOf("lodging") !== -1),
              onChange: function (value) {
                setAttributes({ hide: value ? "lodging" : "" });
              },
              help: __(
                "On by default for vacation rentals and hotels. Uncheck for blogs and chambers.",
                "our-area-guide-concierge"
              ),
            })
          )
        ),
        el(
          "div",
          blockProps,
          el("strong", null, __("Our Area Guide Concierge", "our-area-guide-concierge")),
          el(
            "p",
            { style: { margin: "8px 0 0", fontSize: "13px", color: "#475569" } },
            "Region: " +
              attrs.region +
              (attrs.town ? " · Town: " + attrs.town : "") +
              (attrs.partner ? " · Partner: " + attrs.partner : "") +
              " · Theme: " +
              attrs.theme
          )
        )
      );
    },
    save: function () {
      return null;
    },
  });
})(window.wp);
