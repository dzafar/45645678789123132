<?php defined('ABSPATH') || exit; ?>

<?php
// data-action - определяет обработчик на сервере
// data-form - добавляется для обработки формы через ajax
// data-form-validate - результат валидации полей формы (true/false)
// data-sending - идет ли отправка формы (true/false)
// data-sent - отправлено ли птсьмо (true/false)

// Поля:
// data-min и data-max - количество символов
// data-requiere - обязательное поле
// data-phone - телефон 
?>

<form class="form load-on-vissible--js" data-action="default-handler" data-form data-form-validate data-sending
    data-sent data-module="./modules/form.js?v=1.02">

    <label class="form__label" data-validate>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20" fill="none">
            <path
                d="M13 12C14.2885 12.0001 15.5272 12.4975 16.4578 13.3887C17.3884 14.2798 17.9391 15.4958 17.995 16.783L18 17V18C18.0002 18.5046 17.8096 18.9906 17.4665 19.3605C17.1234 19.7305 16.6532 19.9572 16.15 19.995L16 20H2C1.49542 20.0002 1.00943 19.8096 0.639452 19.4665C0.269471 19.1234 0.0428433 18.6532 0.00500011 18.15L0 18V17C7.44425e-05 15.7115 0.497542 14.4728 1.38866 13.5422C2.27978 12.6116 3.49575 12.0609 4.783 12.005L5 12H13ZM9 0C10.3261 0 11.5979 0.526784 12.5355 1.46447C13.4732 2.40215 14 3.67392 14 5C14 6.32608 13.4732 7.59785 12.5355 8.53553C11.5979 9.47322 10.3261 10 9 10C7.67392 10 6.40215 9.47322 5.46447 8.53553C4.52678 7.59785 4 6.32608 4 5C4 3.67392 4.52678 2.40215 5.46447 1.46447C6.40215 0.526784 7.67392 0 9 0Z"
                fill="#A32A29" />
        </svg>

        <?php $name_placeholder = Get::lang_attr('Imja', 'Имя'); ?>
        <input class="form__input" name="name" placeholder="<?php echo $name_placeholder; ?>" aria-label="Name"
            data-min="2" data-max="40" data-requiere>
    </label>

    <label class="form__label" data-validate>
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
            <path
                d="M18 0H2C0.9 0 0.00999999 0.9 0.00999999 2L0 14C0 15.1 0.9 16 2 16H18C19.1 16 20 15.1 20 14V2C20 0.9 19.1 0 18 0ZM18 4L10 9L2 4V2L10 7L18 2V4Z"
                fill="#A32A29" />
        </svg>

        <input class="form__input" name="email" placeholder="Email" aria-label="Email" data-email data-requiere
            data-min="7" data-max="50">
    </label>

    <label class="form__label" data-validate>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
            <path
                d="M18 13.42V16.956C18.0001 17.2092 17.9042 17.453 17.7316 17.6382C17.559 17.8234 17.3226 17.9363 17.07 17.954C16.633 17.984 16.276 18 16 18C7.163 18 0 10.837 0 2C0 1.724 0.015 1.367 0.046 0.93C0.0637224 0.677444 0.176581 0.441011 0.361804 0.268409C0.547026 0.0958068 0.790823 -0.000114433 1.044 2.56579e-07H4.58C4.70404 -0.000125334 4.8237 0.045859 4.91573 0.12902C5.00776 0.212182 5.0656 0.326583 5.078 0.45C5.101 0.68 5.122 0.863 5.142 1.002C5.34073 2.38892 5.748 3.73783 6.35 5.003C6.445 5.203 6.383 5.442 6.203 5.57L4.045 7.112C5.36445 10.1865 7.81455 12.6365 10.889 13.956L12.429 11.802C12.4919 11.714 12.5838 11.6509 12.6885 11.6237C12.7932 11.5964 12.9042 11.6068 13.002 11.653C14.267 12.2539 15.6156 12.6602 17.002 12.858C17.141 12.878 17.324 12.899 17.552 12.922C17.6752 12.9346 17.7894 12.9926 17.8724 13.0846C17.9553 13.1766 18.0002 13.2961 18 13.42Z"
                fill="#A32A29" />
        </svg>

        <?php $phone_placeholder = Get::lang_attr('Telefon', 'Телефон'); ?>

        <input class="form__input" name="phone" placeholder="<?php echo $phone_placeholder; ?>" aria-label="Phone"
            data-phone data-requiere data-min="8" data-max="19">
    </label>

    <label class="form__label form__label--textarea" data-validate>
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
            <path
                d="M17.71 4.04006C18.1 3.65006 18.1 3.00006 17.71 2.63006L15.37 0.290059C15 -0.0999414 14.35 -0.0999414 13.96 0.290059L12.12 2.12006L15.87 5.87006M0 14.2501V18.0001H3.75L14.81 6.93006L11.06 3.18006L0 14.2501Z"
                fill="#A32A29" />
        </svg>

        <?php $comment_placeholder = Get::lang_attr('Soobshchenije', 'Сообщение'); ?>

        <textarea class="form-contact__input" name="Comment" placeholder="<?php echo $comment_placeholder; ?>"
            aria-label="<?php echo $comment_placeholder; ?>"></textarea>
    </label>

    <button type="submit" class="submit" name="form" value="default form">
        <?php echo Get::lang_attr('otpravitj zajavku', 'Отправить заявку'); ?>

        <svg xmlns="http://www.w3.org/2000/svg" width="49" height="13" viewBox="0 0 49 13" fill="none">
            <path
                d="M42.4604 0.235448C42.4019 0.16558 42.3294 0.108618 42.2477 0.0681949C42.1659 0.0277718 42.0765 0.00477396 41.9853 0.000667499C41.8941 -0.00343896 41.803 0.0114361 41.7179 0.0443444C41.6328 0.0772526 41.5555 0.127472 41.4909 0.191801C41.4263 0.25613 41.3759 0.333157 41.3429 0.417971C41.3099 0.502786 41.295 0.593526 41.2991 0.684408C41.3032 0.77529 41.3263 0.86432 41.3669 0.945821C41.4074 1.02732 41.4646 1.09951 41.5347 1.15777L46.2574 5.869H1.12415C0.955635 5.8779 0.796971 5.95088 0.68085 6.07288C0.564729 6.19489 0.5 6.35663 0.5 6.52477C0.5 6.69291 0.564729 6.85465 0.68085 6.97665C0.796971 7.09866 0.955635 7.17163 1.12415 7.18054H46.2574L41.5273 11.8862C41.4083 12.0105 41.3418 12.1756 41.3418 12.3474C41.3418 12.5192 41.4083 12.6843 41.5273 12.8086C41.588 12.8692 41.6601 12.9174 41.7396 12.9502C41.819 12.9831 41.9041 13 41.9901 13C42.0761 13 42.1613 12.9831 42.2407 12.9502C42.3201 12.9174 42.3923 12.8692 42.453 12.8086L48.3031 6.97947C48.3654 6.91976 48.4149 6.84813 48.4487 6.76889C48.4826 6.68965 48.5 6.60442 48.5 6.51831C48.5 6.4322 48.4826 6.34697 48.4487 6.26773C48.4149 6.18849 48.3654 6.11687 48.3031 6.05715L42.4604 0.235448Z"
                fill="#151515" />
        </svg>
    </button>

    <label class="text--14 formlabel contacts-form__checkbox-label form__checkbox-label" data-validate data-agree>
        <input class="contacts-form__checkbox-input form__checkbox-input" name="agree" aria-label="agree"
            type="checkbox" data-requiere>

        <?= Get::lang_attr('Ja soglasen(na) na obrabotku personaljnih dannih', 'Я согласен(на) на обработку персональных данных'); ?>
    </label>


    <!-- Безопасность -->
    <input class="razzylom" name="razzylom" aria-label="Next" autocomplete="off">
    <input type="hidden" name="_wpnonce" value="<?= wp_create_nonce('default-handler'); ?>">
</form>

<h3 class="form__notice" data-responce>
    <?= Get::lang_attr('Uspeshno otpravleno!', 'Успешно отправлено!') ?>
</h3>