/*
    Ajax Like MOD - reactions (plain JavaScript)
    Used by the core, Alpha, Integrastyle and Mech2 styles.
    Legacy like/unlike/list handlers in assets/js/jquery/common.js are left untouched.
*/
(function ()
{
    'use strict';

    var REACTION_SELECTOR = '[data-ajaxreact-bar]';

    function closeMenus(except)
    {
        var open = document.querySelectorAll('.ajaxlike-react-picker.is-open');

        for (var i = 0; i < open.length; i++)
        {
            if (open[i] === except)
            {
                continue;
            }

            open[i].classList.remove('is-open');
            open[i].querySelector('.ajaxlike-react-menu').hidden = true;
            open[i].querySelector('[data-ajaxreact-toggle]').setAttribute('aria-expanded', 'false');
        }
    }

    function toggleMenu(toggle)
    {
        var picker = toggle.closest('.ajaxlike-react-picker');
        var menu = picker.querySelector('.ajaxlike-react-menu');
        var opening = menu.hidden;

        closeMenus(picker);
        menu.hidden = !opening;
        picker.classList.toggle('is-open', opening);
        toggle.setAttribute('aria-expanded', opening ? 'true' : 'false');

        if (opening)
        {
            var first = menu.querySelector('.ajaxlike-react-option:not([disabled])');
            if (first)
            {
                first.focus();
            }
        }
    }

    function buildUrl(callback, params)
    {
        var query = [];

        for (var key in params)
        {
            if (Object.prototype.hasOwnProperty.call(params, key))
            {
                query.push(encodeURIComponent(key) + '=' + encodeURIComponent(params[key]));
            }
        }

        // LIKE_CALLBACK comes from append_sid() and may contain &amp;
        callback = String(callback).replace(/&amp;/g, '&');

        return callback + (callback.indexOf('?') === -1 ? '?' : '&') + query.join('&');
    }

    function react(option)
    {
        var bar = option.closest(REACTION_SELECTOR);
        var container = bar ? bar.parentNode : null;

        if (!bar || !container || bar.classList.contains('is-busy'))
        {
            return;
        }

        bar.classList.add('is-busy');

        var url = buildUrl(bar.getAttribute('data-callback'), {
            ajaxlike_rnd: new Date().getTime(),
            t: bar.getAttribute('data-topic-id'),
            p: bar.getAttribute('data-post-id'),
            like_from: bar.getAttribute('data-like-from'),
            ajaxlike_action: 'react',
            reaction: option.getAttribute('data-ajaxreact-id'),
            ajaxlike_data: ''
        });

        fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response)
            {
                return response.text();
            })
            .then(function (html)
            {
                if (html.indexOf('data-ajaxreact-bar') === -1)
                {
                    throw new Error(html);
                }

                container.innerHTML = html;
            })
            .catch(function (error)
            {
                bar.classList.remove('is-busy');
                closeMenus(null);

                if (window.console)
                {
                    window.console.warn('Ajax reactions:', error && error.message ? error.message : error);
                }
            });
    }

    function getDialog()
    {
        var dialog = document.getElementById('ajaxlike-react-dialog');

        if (!dialog)
        {
            dialog = document.createElement('dialog');
            dialog.id = 'ajaxlike-react-dialog';
            dialog.className = 'ajaxlike-react-dialog';
            dialog.innerHTML = '<header class="ajaxlike-react-dialog-head"><h3></h3><button type="button" class="ajaxlike-react-dialog-close" data-ajaxreact-close>&times;</button></header><div class="ajaxlike-react-dialog-body"></div>';
            document.body.appendChild(dialog);

            dialog.addEventListener('click', function (event)
            {
                if (event.target === dialog || event.target.closest('[data-ajaxreact-close]'))
                {
                    dialog.close();
                }
            });
        }

        return dialog;
    }

    function showList(trigger)
    {
        var bar = trigger.closest(REACTION_SELECTOR);

        if (!bar)
        {
            return;
        }

        var dialog = getDialog();
        var body = dialog.querySelector('.ajaxlike-react-dialog-body');
        var close = dialog.querySelector('[data-ajaxreact-close]');

        dialog.querySelector('h3').textContent = trigger.getAttribute('data-list-title') || '';
        close.setAttribute('aria-label', trigger.getAttribute('data-list-close') || 'Close');
        body.innerHTML = '<p class="ajaxlike-react-loading">&hellip;</p>';

        if (typeof dialog.showModal === 'function')
        {
            dialog.showModal();
        }
        else
        {
            dialog.setAttribute('open', 'open');
        }

        var url = buildUrl(bar.getAttribute('data-callback'), {
            ajaxlike_rnd: new Date().getTime(),
            t: bar.getAttribute('data-topic-id'),
            p: bar.getAttribute('data-post-id'),
            ajaxlike_action: 'fulllist',
            ajaxlike_data: ''
        });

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
                    if (!data[i].username_full)
                    {
                        continue;
                    }

                    var key = String(data[i].reaction || 'like').replace(/[^a-z]/g, '');

                    html += '<div class="ajaxlike-react-row">'
                        + '<div class="ajaxlike-react-avatar">' + (data[i].avatar || '') + '</div>'
                        + '<div class="ajaxlike-react-user">' + data[i].username_full + '<small>' + (data[i].date || '') + '</small></div>'
                        + '<span class="ajaxlike-react-count reaction-' + key + '" title="' + String(data[i].reaction_name || '').replace(/"/g, '&quot;') + '">'
                        + '<svg class="css-icon ajaxlike-icon" aria-hidden="true" focusable="false"><use href="#icon-reaction-' + key + '"></use></svg></span>'
                        + '</div>';
                }

                body.innerHTML = html;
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

        var toggle = target.closest('[data-ajaxreact-toggle]');
        if (toggle)
        {
            event.preventDefault();
            toggleMenu(toggle);
            return;
        }

        var option = target.closest('[data-ajaxreact-id]');
        if (option)
        {
            event.preventDefault();
            react(option);
            return;
        }

        var list = target.closest('[data-ajaxreact-list]');
        if (list)
        {
            event.preventDefault();
            showList(list);
            return;
        }

        if (!target.closest('.ajaxlike-react-picker'))
        {
            closeMenus(null);
        }
    });

    document.addEventListener('keydown', function (event)
    {
        if (event.key === 'Escape')
        {
            closeMenus(null);
        }
    });
})();
