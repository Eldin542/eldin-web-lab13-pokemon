// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showPokemon() {
  const name = $('#name').val();
  $('#result').text('Loading…');
  $.ajax({ url: 'api/pokemon.php', data: { name: name }, dataType: 'json' })
    .done(function (p) {
        $('#result').empty().append(
        $('<h2 class="h4">').text(p.name),
        p.image ? $('<img width="150">').attr({ src: p.image, alt: p.name }) : null,
        $('<p class="mb-1">').text(p.types.join(', ')),
        $('<p class="mb-0">').text(p.height + ' m · ' + p.weight + ' kg')
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showPokemon);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showPokemon();
});
