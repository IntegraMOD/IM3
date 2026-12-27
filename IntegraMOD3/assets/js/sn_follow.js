/**
 * Social Network Follow - friends / followers list modal.
 * Triggers: <a data-sn-follow-list="URL" data-list-title="..." data-list-close="...">
 */
(function ()
{
    'use strict';

    function getDialog()
    {
        var dialog = document.getElementById('sn-follow-dialog');

        if (!dialog)
        {
            dialog = document.createElement('dialog');
            dialog.id = 'sn-follow-dialog';
            dialog.className = 'ajaxlike-react-dialog sn-follow-dialog';
            dialog.innerHTML = '<header class="ajaxlike-react-dialog-head"><h3></h3><button type="button" class="ajaxlike-react-dialog-close" data-sn-follow-close>&times;</button></header><div class="ajaxlike-react-dialog-body"></div>';
            document.body.appendChild(dialog);

            dialog.addEventListener('click', function (event)
            {
                if (event.target === dialog || event.target.closest('[data-sn-follow-close]'))
                {
                    dialog.close();
                }
            });
        }

        return dialog;
    }

    function showList(trigger)
    {
        var dialog = getDialog();
        var body = dialog.querySelector('.ajaxlike-react-dialog-body');

        dialog.querySelector('h3').textContent = trigger.getAttribute('data-list-title') || '';
        dialog.querySelector('[data-sn-follow-close]').setAttribute('aria-label', trigger.getAttribute('data-list-close') || 'Close');
        body.innerHTML = '<p class="ajaxlike-react-loading">&hellip;</p>';

        if (typeof dialog.showModal === 'function')
        {
            dialog.showModal();
        }
        else
        {
            dialog.setAttribute('open', 'open');
        }

        var url = trigger.getAttribute('data-sn-follow-list').replace(/&amp;/g, '&');

        fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response)
            {
                return response.json();
            })
            .then(function (data)
            {
                var html = '';

                for (var i = 0; data && i < data.length; i++)
                {
                    html += '<div class="ajaxlike-react-row">'
                        + '<div class="ajaxlike-react-avatar">' + (data[i].avatar || '') + '</div>'
                        + '<div class="ajaxlike-react-user">' + data[i].username_full + '<small>' + (data[i].date || '') + '</small></div>'
                        + '</div>';
                }

                body.innerHTML = html || '<p></p>';

                if (!html)
                {
                    body.firstChild.textContent = trigger.getAttribute('data-list-empty') || '';
                }
            })
            .catch(function ()
            {
                body.innerHTML = '';
            });
    }

    document.addEventListener('click', function (event)
    {
        var target = event.target;

        if (!target || typeof target.closest !== 'function')
        {
            return;
        }

        var trigger = target.closest('[data-sn-follow-list]');
        if (trigger)
        {
            event.preventDefault();
            showList(trigger);
        }
    });
})();
