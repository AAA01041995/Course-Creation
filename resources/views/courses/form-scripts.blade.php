<script>
$(function(){
  // We'll store modules data in JS and then serialize to hidden inputs before submit
  let modules = @json(isset($modules) ? $modules : (old('modules') ?: []));

  function renderModules() {
    $('#modulesContainer').empty();
    modules.forEach((m, mi) => {
      const $t = $($('#moduleTemplate').html());
      $t.find('.module-label').text('Module ' + (mi+1));
      $t.find('.module-title').val(m.title || '');
      $t.find('.module-desc').val(m.description || '');

      // contents
      const $contentsList = $t.find('.contents-list');
      (m.contents || []).forEach((c, ci) => {
        const $c = $($('#contentTemplate').html());
        $c.find('.content-title').val(c.title || '');
        $c.find('.content-type').val(c.video_source_type || '');
        $c.find('.content-url').val(c.video_url || '');
        $c.find('.content-length').val(c.length || '');
        // attach remove handler
        $c.find('.remove-content').on('click', () => {
          modules[mi].contents.splice(ci,1);
          renderModules();
        });
        $contentsList.append($c);
      });

      // add content handler
      $t.find('.add-content-btn').on('click', () => {
        modules[mi].contents = modules[mi].contents || [];
        modules[mi].contents.push({title:'',video_source_type:'',video_url:'',length:''});
        renderModules();
      });

      // toggle & remove module
      $t.find('.remove-module').on('click', () => {
        modules.splice(mi,1);
        renderModules();
      });

      $t.find('.toggle-module').on('click', function(){
        $t.find('.module-desc, .contents-list').slideToggle();
      });

      // Save edits back to modules array when fields change
      $t.find('.module-title').on('input', function(){ modules[mi].title = $(this).val(); });
      $t.find('.module-desc').on('input', function(){ modules[mi].description = $(this).val(); });

      $('#modulesContainer').append($t);
    });

    // After rendering, attach dynamic listeners for content remove (because indices change)
    $('#modulesContainer .module-card').each(function(mi){
      $(this).find('.contents-list .content-card').each(function(ci){
        $(this).find('.remove-content').off('click').on('click', () => {
          modules[mi].contents.splice(ci,1);
          renderModules();
        });
        $(this).find('.toggle-content').off('click').on('click', function(){
          $(this).closest('.content-card').find('.content-title, .content-type, .content-url, .content-length').slideToggle();
        });
        // update on input
        $(this).find('.content-title').on('input', function(){ modules[mi].contents[ci].title = $(this).val(); });
        $(this).find('.content-type').on('change', function(){ modules[mi].contents[ci].video_source_type = $(this).val(); });
        $(this).find('.content-url').on('input', function(){ modules[mi].contents[ci].video_url = $(this).val(); });
        $(this).find('.content-length').on('input', function(){ modules[mi].contents[ci].length = $(this).val(); });
      });
    });
  }

  // initial render
  renderModules();

  // add module button
  $('#addModuleBtn').on('click', function(){
    modules.push({title:'',description:'',contents:[]});
    renderModules();
  });

  // Before form submit: build hidden inputs to send nested structure
  $('#courseForm').on('submit', function(){
    // remove old inputs if any
    $('input[name^="modules"], textarea[name^="modules"]').remove();

    modules.forEach(function(m, mi){
      // create module fields
      $('<input>').attr({type:'hidden', name:`modules[${mi}][title]`, value: m.title || ''}).appendTo('#courseForm');
      $('<input>').attr({type:'hidden', name:`modules[${mi}][description]`, value: m.description || ''}).appendTo('#courseForm');

      (m.contents || []).forEach(function(c, ci){
        $('<input>').attr({type:'hidden', name:`modules[${mi}][contents][${ci}][title]`, value: c.title || ''}).appendTo('#courseForm');
        $('<input>').attr({type:'hidden', name:`modules[${mi}][contents][${ci}][video_source_type]`, value: c.video_source_type || ''}).appendTo('#courseForm');
        $('<input>').attr({type:'hidden', name:`modules[${mi}][contents][${ci}][video_url]`, value: c.video_url || ''}).appendTo('#courseForm');
        $('<input>').attr({type:'hidden', name:`modules[${mi}][contents][${ci}][length]`, value: c.length || ''}).appendTo('#courseForm');
      });
    });

    // allow submit to continue
  });
});
</script>
