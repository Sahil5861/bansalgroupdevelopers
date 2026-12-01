(function ($, w) {
    'use strict';

    const Auth = w.Auth = {

        /*
        |--------------------------------------------------------------------------
        | Login
        |--------------------------------------------------------------------------
        */

        login: function (email, password, remember) {

            return $.ajax({
                url: '/login',
                type: 'POST',

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                data: {
                    email: String(email).trim(),
                    password: password,
                    remember: remember ? 1 : 0
                }
            });
        },

        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        logout: function () {

            // Laravel logout must be POST, not GET.
            const $form = $('<form>', {
                method: 'POST',
                action: '/admin/logout'
            });

            $('<input>', {
                type: 'hidden',
                name: '_token',
                value: $('meta[name="csrf-token"]').attr('content')
            }).appendTo($form);

            $('body').append($form);

            $form.trigger('submit');
        }
    };


    /*
    |--------------------------------------------------------------------------
    | UI Initialization
    |--------------------------------------------------------------------------
    */

    $(function () {

        /*
        |--------------------------------------------------------------------------
        | User Information
        |--------------------------------------------------------------------------
        */

        const $body = $('body');

        const userName = $body.attr('data-user-name');
        const userEmail = $body.attr('data-user-email');
        const userRole = $body.attr('data-user-role');

        if (userName) {

            $('.js-user-name').text(userName);
            $('.js-user-email').text(userEmail || '');
            $('.js-user-role').text(userRole || 'Administrator');

            const initials = userName
                .trim()
                .split(/\s+/)
                .map(function (word) {
                    return word.charAt(0);
                })
                .join('')
                .slice(0, 2)
                .toUpperCase();

            $('.js-user-init').text(initials);
        }


        /*
        |--------------------------------------------------------------------------
        | Sidebar Mobile
        |--------------------------------------------------------------------------
        */

        const $sb = $('#sidebar');
        const $ov = $('.sb-overlay');

        function toggleSb(open) {

            $sb.toggleClass('open', open);
            $ov.toggleClass('show', open);

            $('body').toggleClass('no-scroll', open);
        }

        $('.menu-btn').on('click', function () {
            toggleSb(!$sb.hasClass('open'));
        });

        $ov.on('click', function () {
            toggleSb(false);
        });

        $sb.find('a.sb-link').on('click', function () {
            toggleSb(false);
        });


        /*
        |--------------------------------------------------------------------------
        | Dropdowns
        |--------------------------------------------------------------------------
        */

        $('.dd > [data-dd]').on('click', function (e) {

            e.stopPropagation();

            const $dd = $(this).closest('.dd');
            const wasOpen = $dd.hasClass('open');

            $('.dd').removeClass('open');

            $dd.toggleClass('open', !wasOpen);
        });

        $(document).on('click', function (e) {

            if (!$(e.target).closest('.dd').length) {
                $('.dd').removeClass('open');
            }
        });


        /*
        |--------------------------------------------------------------------------
        | Logout Confirmation
        |--------------------------------------------------------------------------
        */

        $(document).on('click', '[data-logout]', function (e) {

            e.preventDefault();

            $('.dd').removeClass('open');

            UI.Popup.confirm({

                title: 'Log out?',

                message: 'You will need to sign in again to manage properties and tasks.',

                confirmText: 'Log out',

                tone: 'warn',

                icon: 'bi-box-arrow-right',

                onConfirm: function () {
                    Auth.logout();
                }

            });
        });


        /*
        |--------------------------------------------------------------------------
        | Open Tasks Badge
        |--------------------------------------------------------------------------
        */

        if (w.Store) {

            $('.js-open-tasks').text(

                Store.all().filter(function (task) {
                    return task.status !== 'done';
                }).length

            );
        }

    });

})(jQuery, window);
