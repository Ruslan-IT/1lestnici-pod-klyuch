<style>

    /* Нейтральный минималистичный стиль */
    #cookie-consent {
        position: fixed;
        left: 16px;
        right: 16px;
        bottom: 16px;
        max-width: 980px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.12);
        padding: 14px 16px;
        display: flex;
        gap: 12px;
        align-items: center;
        z-index: 99999;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        color: #202124;
    }

    /* Иконка слева */
    #cookie-consent .cc-icon {
        flex: 0 0 48px;
        height: 48px;
        border-radius: 8px;
        background: linear-gradient(135deg, #f1f3f4 0%, #e9eef0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    /* Текст и ссылки */
    #cookie-consent .cc-text {
        flex: 1 1 auto;
        font-size: 14px;
        line-height: 1.35;
    }

    /* Кнопки */
    #cookie-consent .cc-actions {
        flex: 0 0 auto;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    #cookie-consent .cc-btn {
        padding: 8px 12px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
    }

    #cookie-consent .cc-btn-accept {
        background: #669913; /* ваш цвет */
        color: #fff;
    }

    #cookie-consent .cc-btn-more {
        background: transparent;
        color: #333;
        border: 1px solid rgba(0,0,0,0.08);
    }

    /* Закрывающий крестик (маленький) */
    #cookie-consent .cc-close {
        background: transparent;
        border: none;
        font-size: 18px;
        cursor: pointer;
        color: rgba(0,0,0,0.5);
    }

    /* Адаптив */
    @media (max-width: 520px) {
        #cookie-consent { flex-direction: column; align-items: stretch; gap: 10px; padding: 12px; }
        #cookie-consent .cc-actions { justify-content: flex-end; }
    }

</style>

<div id="cookie-consent" role="dialog" aria-live="polite" aria-label="Cookie consent">
    <div class="cc-icon" aria-hidden="true">🍪</div>
    <div class="cc-text">
        Продолжая пользоваться сайтом, вы соглашаетесь с условиями использования файлов cookie.
        <div style="margin-top:6px;">
            <a href="{{ url('/user_agreement') }}" target="_blank" rel="noopener"
               style="font-size:13px;color:#3366cc;text-decoration:underline;">
                Пользовательское соглашение
            </a>
        </div>
    </div>
    <div class="cc-actions">
        <button class="cc-btn cc-btn-more" id="cc-decline" title="Отклонить">Отклонить</button>
        <button class="cc-btn cc-btn-accept" id="cc-accept" title="Принять">Принять</button>
        <button class="cc-close" id="cc-close" aria-label="Закрыть">&times;</button>
    </div>
</div>



<script>
    $(function() {
        console.log('1. jQuery ready');

        const key = 'site_cookie_consent_v1';
        const $popup = $('#cookie-consent');

        function show() {
            console.log('Показ попапа');
            $popup.fadeIn(250);
        }

        function hide() {
            console.log('Скрытие попапа');
            $popup.fadeOut(250);
        }

        // Проверяем localStorage ДО показа
        let accepted = null;
        try {
            accepted = localStorage.getItem(key);
        } catch (e) {
            console.warn('localStorage недоступен:', e);
        }

        if (accepted === 'accepted' || accepted === 'declined') {
            //console.log('Cookie уже принято или отклонено');
            $popup.hide(); // На всякий случай сразу скрываем
            return;
        }

        // Если не принято/отклонено — показываем
        setTimeout(show, 300);

        // Обработчики
        $(document).on('click', '#cc-accept', function() {
            try { localStorage.setItem(key, 'accepted'); } catch (e) {}
            hide();
        });

        $(document).on('click', '#cc-decline, #cc-close', function() {
            try { localStorage.setItem(key, 'declined'); } catch (e) {}
            hide();
        });

        console.log('Скрипт инициализирован полностью ✅');
    });
</script>


