/* Presets apply on an editor selection, never on undo or front-end render. */
(() => {
 'use strict';
 function register() {
  if (!window.elementor?.hooks || register.done) return;
  register.done = true;
  elementor.hooks.addAction('panel/open_editor/widget', (panel, model) => {
   panel.$el.off('change.cdnNavPreset');
   if (model.get('widgetType') !== 'calico-drilldown-navigation') return;
   panel.$el.on('change.cdnNavPreset', 'select[data-setting="design_preset"]', function () {
    const source = window.cdnNavPresets?.presets?.[this.value];
    const container = elementor.getContainer(model.id);
    if (!source || !container || !window.$e?.run) return;
    const settings = model.get('settings');
    const next = JSON.parse(JSON.stringify(source));
    const globals = {...(settings.get('__globals__') || {})};
    Object.keys(next).filter(key => key !== '__globals__').forEach(key => { if (key in globals) globals[key] = ''; });
    next.__globals__ = {...globals, ...next.__globals__};
    $e.run('document/elements/settings', {container, settings:next});
   });
  });
 }
 if (window.jQuery) jQuery(window).on('elementor:init', register);
 register();
})();
