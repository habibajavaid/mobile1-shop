$(function () {
  const token = $('meta[name="token"]').attr('content');
  let editing = null;                          // the row currently being typed in

  // Small helpers that build safe HTML (text is always escaped)
  const el = (tag, cls, value) => $(`<${tag}>`).addClass(cls).text(value ?? '');
  const html = (...nodes) => $('<div>').append(...nodes).html();
  const picture = src => $('<img width="56" height="56" class="object-fit-contain rounded" alt="">').attr('src', src);

  // Show a designed cell on screen, but sort and search on plain text
  const column = (display, plain) => ({
    data: null,
    render: (data, type, row) => type === 'display' ? display(row) : plain(row)
  });

  const table = $('#productTable').DataTable({
    ajax: { url: 'api.php?action=list', error: showError },
    autoWidth: false,
    order: [],
    pageLength: 5,
    layout: { topStart: null, topEnd: null, bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
    language: { paginate: { previous: 'Previous', next: 'Next' } },
    columns: [
      column(r => html(el('span', 'text-secondary', '#' + r.id)), r => Number(r.id)),
      column(
        r => html($('<div class="d-flex align-items-center gap-2">').append(
          picture(r.image),
          $('<div>').append(el('div', 'fw-semibold', r.name), el('div', 'small text-secondary', r.model),
            el('div', 'small text-secondary', r.description)))),
        r => `${r.name} ${r.model} ${r.description}`),
      column(r => html(el('span', 'badge rounded-pill text-bg-light border', r.brand)), r => r.brand),
      column(
        r => html(el('div', 'small', `${r.ram} / ${r.storage}`), el('div', 'small text-secondary', `${r.color}, ${r.battery}`)),
        r => `${r.ram} ${r.storage} ${r.color} ${r.battery}`),
      column(r => html(el('span', 'fw-semibold text-nowrap', 'Rs ' + Number(r.price).toLocaleString('en-US'))), r => Number(r.price)),
      column(
        r => html(el('span', 'badge rounded-pill ' + (r.stock < 10
          ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success-emphasis'), r.stock + ' in stock')),
        r => Number(r.stock)),
      {
        data: null, orderable: false, searchable: false, className: 'text-end',
        defaultContent:
          '<div class="text-nowrap"><button class="btn btn-sm btn-warning me-1 edit-btn" title="Edit" aria-label="Edit"><i class="bi bi-pencil-fill"></i></button>' +
          '<button class="btn btn-sm btn-danger delete-btn" title="Delete" aria-label="Delete"><i class="bi bi-trash-fill"></i></button></div>'
      }
    ]
  });
  $('#productTable').wrap('<div class="table-responsive"></div>');

  $('#search').on('input', function () { table.search(this.value).draw(); });
  table.on('draw', () => $('#count').text(`Showing ${table.page.info().recordsDisplay} products`));

  // Do not redraw (sort, search, page) while a row is being typed in
  table.on('preDraw', () => editing === null);

  // Build a row of inputs with a tick (save) and a cross (cancel)
  function inputRow(data) {
    const $row = $('<tr class="table-warning"></tr>').data('id', data.id || '');
    const input = name => {
      const number = name === 'price' || name === 'stock';
      return $('<input class="form-control form-control-sm mb-1">')
        .attr({ name: name, type: number ? 'number' : 'text', min: number ? 0 : null, placeholder: name, 'aria-label': name })
        .val(data[name] ?? '');
    };

    const $preview = picture(data.image || '').addClass('d-block mb-1').toggleClass('d-none', !data.image);
    const $file = $('<input type="file" name="image" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp" aria-label="picture">')
      .on('change', function () {
        if (this.files[0]) $preview.attr('src', URL.createObjectURL(this.files[0])).removeClass('d-none');
      });

    $row.append(
      $('<td>').text(data.id ? '#' + data.id : 'New'),
      $('<td>').append($preview, input('name'), input('model'), input('description'), $file),
      $('<td>').append(input('brand')),
      $('<td>').append(input('ram'), input('storage'), input('color'), input('battery')),
      $('<td>').append(input('price')),
      $('<td>').append(input('stock')),
      $('<td class="text-end text-nowrap">').append(
        '<button class="btn btn-sm btn-success me-1 save-btn" title="Save" aria-label="Save"><i class="bi bi-check-lg"></i></button>',
        '<button class="btn btn-sm btn-secondary cancel-btn" title="Cancel" aria-label="Cancel"><i class="bi bi-x-lg"></i></button>')
    );
    return $row;
  }

  function busy() {
    if (editing) showAlert('Save (✓) or cancel (✕) the open row first.', 'warning');
    return editing !== null;
  }

  // ADD: put an empty row at the top of the table
  $('#addBtn').on('click', function () {
    if (busy()) return;
    editing = inputRow({});
    $('#productTable tbody .dt-empty').closest('tr').hide();
    $('#productTable tbody').prepend(editing);
    editing.find('[name="name"]').trigger('focus');
  });

  // EDIT: turn the row into inputs
  $('#productTable').on('click', '.edit-btn', function () {
    if (busy()) return;
    const $old = $(this).closest('tr');
    editing = inputRow(table.row($old).data());
    editing.data('old', $old);
    $old.replaceWith(editing);
  });

  $('#productTable').on('click', '.cancel-btn', function () {
    const $old = editing.data('old');
    if ($old) editing.replaceWith($old); else editing.remove();
    $('#productTable tbody .dt-empty').closest('tr').show();
    editing = null;
  });

  // TICK: save the new or edited row
  $('#productTable').on('click', '.save-btn', save);
  $('#productTable').on('keydown', 'input', e => { if (e.key === 'Enter') save(); });

  function save() {
    const id = editing.data('id');
    const form = new FormData();
    form.append('id', id);
    editing.find('input[type!="file"]').each((i, input) => form.append(input.name, input.value));
    const file = editing.find('input[type="file"]')[0].files[0];
    if (file) form.append('image', file);

    const $button = editing.find('.save-btn').prop('disabled', true);
    send(id ? 'update' : 'create', form)
      .done(function (res) {
        editing = null;
        showAlert(res.message, 'success');
        table.ajax.reload(null, false);
      })
      .fail(showError)
      .always(() => $button.prop('disabled', false));
  }

  // DELETE: also removes the phone from the shop page
  $('#productTable').on('click', '.delete-btn', function () {
    if (busy()) return;
    const row = table.row($(this).closest('tr')).data();
    if (!confirm('Delete ' + row.name + '?')) return;
    const form = new FormData();
    form.append('id', row.id);
    send('delete', form)
      .done(function (res) {
        showAlert(res.message, 'success');
        table.ajax.reload(null, false);
      })
      .fail(showError);
  });

  function send(action, form) {
    return $.ajax({
      url: 'api.php?action=' + action, method: 'POST', data: form,
      processData: false, contentType: false, headers: { 'X-CSRF-Token': token }
    });
  }

  function showError(xhr) {
    showAlert(xhr.responseJSON?.message || 'Request failed. Is MySQL running?', 'danger');
  }

  function showAlert(message, type) {
    $('#alertBox').empty().append($('<div class="alert"></div>').addClass('alert-' + type).text(message));
  }
});
