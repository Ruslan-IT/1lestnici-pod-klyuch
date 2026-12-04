<?php

return [
    /*
     * Подтверждённая ссылка на профиль или чат MAX.
     * Пока строка пустая, кнопки видны, но перехода нет.
     * Вставьте адрес сюда или в .env: MAX_PROFILE_URL=
     */
    'max_url' => env('MAX_PROFILE_URL', ''),

    /*
     * Ролик для страницы антресолей.
     * Файл .mp4/.webm/.ogg, ссылка embed или страница Rutube.
     * Страница Rutube на сайте превращается в play/embed, ключ p сохраняется.
     */
    'mezzanine_video_url' => env('MEZZANINE_VIDEO_URL', ''),
];
