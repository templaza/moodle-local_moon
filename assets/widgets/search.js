/**
 * Moon search widget: opens and closes the full screen search. Escape is handled by the dialog itself.
 *
 * @package   local_moon
 * @copyright Copyright (C) 2026 MoonFrame.work.
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or Later
 */
(function () {
  'use strict';

  if (window.moonSearch) { return; }
  window.moonSearch = true;

  document.addEventListener('click', function (event) {
    const button = event.target.closest('.as-search__open, .as-search__close');
    if (!button) { return; }
    const dialog = button.closest('.as-search').querySelector('dialog');
    if (!dialog) { return; }
    if (button.classList.contains('as-search__close')) {
      dialog.close();
      return;
    }
    dialog.showModal();
    const field = dialog.querySelector('input[type="search"]');
    field.focus();
    field.select();
  });
})();
