
<?php
require_once __DIR__.'/includes/academy.php';

$loginMode = basename($_SERVER['SCRIPT_NAME']) === 'login.php';

$pageTitle = $loginMode
    ? tr('Кіру','Вход','Sign in')
    : tr('Тіркелу','Регистрация','Register');

require_once __DIR__.'/includes/header.php';

$messages = [
    'bad' => tr('Пошта немесе телефонды дұрыс енгізіңіз.','Введите корректную почту или телефон.','Enter a valid email or phone.'),
    'name' => tr('Аты-жөніңізді енгізіңіз.','Введите имя.','Enter your name.'),
    'password' => tr('Құпиясөз кемінде 6 таңба болуы керек.','Минимум 6 символов.','Minimum 6 characters.'),
    'mismatch' => tr('Құпиясөздер сәйкес емес.','Пароли не совпадают.','Passwords do not match.'),
    'sent' => tr('Поштаға растау сілтемесі жіберілді.','Ссылка подтверждения отправлена.','Verification link sent.'),
    'verify' => tr('Алдымен поштаңызды растаңыз.','Подтвердите почту.','Verify your email first.'),
    'sms' => tr('SMS кодын енгізіңіз.','Введите SMS-код.','Enter SMS code.'),
    'reset' => tr('Аккаунт бар болса, қалпына келтіру сілтемесі жіберіледі.','Если аккаунт существует, ссылка будет отправлена.','If the account exists, a reset link will be sent.'),
    'auth/email-already-in-use' => tr('Бұл пошта бұрын тіркелген.','Почта уже зарегистрирована.','Email already registered.'),
    'auth/too-many-requests' => tr('Тым көп әрекет. Кейін қайталаңыз.','Слишком много попыток.','Too many attempts.'),
    'auth/invalid-credential' => tr('Пошта немесе құпиясөз қате.','Неверная почта или пароль.','Incorrect email or password.'),
    'auth/billing-not-enabled' => tr('SMS қызметі қосылмаған.','SMS недоступны.','SMS unavailable.'),
    'auth/invalid-verification-code' => tr('SMS коды қате.','Неверный SMS-код.','Incorrect SMS code.'),
    'auth/network-request-failed' => tr('Интернет байланысын тексеріңіз.','Проверьте интернет.','Check your connection.'),
    'generic' => tr('Әрекет орындалмады.','Не удалось выполнить действие.','Unable to complete action.'),
    'continue' => tr('SMS-код жіберу','Отправить SMS','Send SMS'),
    'normal' => $pageTitle
];
?>

<style>
.ew-auth {
    max-width:460px;
    margin:48px auto;
    padding:32px;
    background:#fff;
    color:#19203c;
    border:1px solid #e0dff4;
    border-radius:26px;
    box-shadow:0 18px 65px #5140a91c;
}

.ew-auth * {
    box-sizing:border-box;
}

.ew-auth [hidden] {
    display:none!important;
}

.ew-auth h1,
.ew-auth h2,
.ew-auth p {
    text-align:center;
}

.ew-auth h1 {
    color:#5943d8;
    font-size:28px;
    margin:0;
}

.ew-auth h2 {
    margin:22px 0;
}

.ew-auth input {
    width:100%;
    max-width:none;
    margin:5px 0 12px;
    padding:13px;
    border:1px solid #d8d9eb;
    border-radius:12px;
    background:#f7f7fd;
    color:#19203c;
}

.ew-auth label {
    display:block;
    font-size:14px;
    font-weight:600;
}

.ew-auth button {
    cursor:pointer;
}

.ew-auth .primary,
.ew-auth .google {
    width:100%;
    padding:13px;
    border-radius:12px;
    border:0;
    background:#5943d8;
    color:white;
    font-weight:700;
    margin:8px 0;
}

.ew-auth .google {
    background:white;
    color:#19203c;
    border:1px solid #d8d9eb;
}

.ew-auth .link {
    background:none;
    border:0;
    color:#5943d8;
    padding:4px;
    font-size:14px;
}

.ew-auth .tabs {
    display:flex;
    gap:8px;
    margin:20px 0;
}

.ew-auth .tabs a {
    flex:1;
    text-align:center;
    padding:10px;
    border-radius:10px;
    background:#f0edff;
    color:#5943d8;
    text-decoration:none;
}

.ew-auth .tabs .active {
    background:#5943d8;
    color:white;
}

.ew-auth #message {
    overflow-wrap:anywhere;
    color:#5943d8;
    min-height:1em;
}

.ew-auth button:disabled {
    opacity:.55;
    cursor:wait;
}

.ew-auth .pw {
    position:relative;
}

.ew-auth .pw input {
    padding-right:100px;
}

.ew-auth .pw button {
    position:absolute;
    right:8px;
    top:12px;
}

@media(max-width:520px) {
    .ew-auth {
        margin:20px 12px;
        padding:20px;
    }
}
</style>

<main class="ew-auth">

<h1>Edu Web Academy</h1>

<div class="tabs">
    <a class="<?=$loginMode?'active':''?>"
       href="login.php">
       <?=tr('Кіру','Вход','Sign in')?>
    </a>

    <a class="<?=$loginMode?'':'active'?>"
       href="register.php">
       <?=tr('Тіркелу','Регистрация','Register')?>
    </a>
</div>

<h2><?=e($pageTitle)?></h2>

<div <?=$loginMode?'hidden':''?>>
    <label for="name">
        <?=tr('Аты-жөніңіз','Имя и фамилия','Full name')?>
    </label>
    <input id="name" autocomplete="name">
</div>

<label for="identity">
    <?=tr('Электрондық пошта немесе телефон','Почта или телефон','Email or phone')?>
</label>

<input id="identity"
       type="text"
       autocomplete="username"
       placeholder="name@example.com / +77001234567">

<div id="passwordArea">

    <label for="password">
        <?=tr('Құпиясөз','Пароль','Password')?>
    </label>

    <div class="pw">
        <input id="password"
               type="password"
               autocomplete="<?=$loginMode?'current-password':'new-password'?>">

        <button type="button"
                class="link"
                id="toggle">
            <?=tr('Көрсету','Показать','Show')?>
        </button>
    </div>

    <div <?=$loginMode?'hidden':''?>>
        <label for="confirmPassword">
            <?=tr('Құпиясөзді қайталаңыз','Повторите пароль','Repeat password')?>
        </label>

        <input id="confirmPassword"
               type="password"
               autocomplete="new-password">
    </div>

    <button type="button"
            class="link"
            id="reset"
            <?=$loginMode?'':'hidden'?>>
        <?=tr('Құпиясөзді ұмыттыңыз ба?','Забыли пароль?','Forgot password?')?>
    </button>

</div>

<div id="recaptcha-container"></div>

<button class="primary"
        id="submit"
        type="button">
    <?=e($pageTitle)?>
</button>

<div id="smsArea" hidden>

    <label for="code">SMS-код</label>

    <input id="code"
           inputmode="numeric"
           maxlength="6"
           autocomplete="one-time-code">

    <button class="primary"
            id="confirm"
            type="button">
        <?=tr('Растау','Подтвердить','Verify')?>
    </button>

</div>

<button class="primary"
        id="verify"
        hidden
        type="button">
    <?=tr('Поштаны растадым','Почта подтверждена','I verified my email')?>
</button>

<hr>

<button class="google"
        id="google"
        type="button">
    Google · <?=tr('Жалғастыру','Продолжить','Continue')?>
</button>

<p id="message"
   role="status"
   aria-live="polite"></p>

</main>

<script type="module">

import {
    auth,
    googleProvider,
    RecaptchaVerifier,
    signInWithPhoneNumber,
    signInWithPopup,
    createUserWithEmailAndPassword,
    sendEmailVerification,
    signInWithEmailAndPassword,
    sendPasswordResetEmail
} from './firebase-config.js?v=3';

import {
    updateProfile
} from 'https://www.gstatic.com/firebasejs/11.10.0/firebase-auth.js';

const loginMode = <?=json_encode($loginMode)?>;

const t = <?=json_encode(
    $messages,
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT |
    JSON_UNESCAPED_UNICODE
)?>;

const el = id => document.getElementById(id);

const msg = text => {
    el('message').textContent = text;
};

const identity = () =>
    el('identity').value.trim();

const phone = () =>
    identity().replace(/[\s()-]/g,'');

const isPhone = () =>
    /^\+?\d[\d\s()-]*$/.test(identity());

const emailOk = () =>
    /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(identity());

let verifier;
let confirmation;
let busy = false;

function sync() {
    el('passwordArea').hidden = isPhone();

    el('submit').textContent =
        isPhone() ? t.continue : t.normal;
}

el('identity').addEventListener('input', () => {

    confirmation = null;

    el('smsArea').hidden = true;
    el('verify').hidden = true;

    if (verifier) {
        verifier.clear();
        verifier = null;
    }

    sync();
});

sync();

el('toggle').onclick = () => {

    const p = el('password');

    p.type = p.type === 'password'
        ? 'text'
        : 'password';

    el('toggle').textContent =
        p.type === 'password'
        ? <?=json_encode(tr('Көрсету','Показать','Show'))?>
        : <?=json_encode(tr('Жасыру','Скрыть','Hide'))?>;
};

async function run(fn) {

    if (busy) return;

    busy = true;

    const buttons = [
        ...document.querySelectorAll('.ew-auth button')
    ];

    buttons.forEach(b => b.disabled = true);

    msg('');

    try {

        await fn();

    } catch (e) {

        console.error(
            'AUTH ERROR:',
            e.code || e.name || 'UNKNOWN_ERROR'
        );

        msg(t[e.code] || t.generic);

    } finally {

        busy = false;

        buttons.forEach(b => b.disabled = false);
    }
}

async function server(user) {

    console.log('AUTH STEP: TOKEN');

    const idToken = await user.getIdToken(true);

    console.log('AUTH STEP: PHP REQUEST');

    const r = await fetch('./firebase-login.php', {
        method:'POST',
        credentials:'same-origin',
        headers:{
            'Content-Type':'application/json'
        },
        body:JSON.stringify({idToken})
    });

    console.log('SERVER STATUS:', r.status);

    let data;

    try {

        data = await r.json();

    } catch {

        console.error('INVALID_SERVER_RESPONSE');

        throw new Error('INVALID_SERVER_RESPONSE');
    }

    if (r.ok && data.success) {

        console.log('LOGIN SUCCESS');

        const allowed = [
            'admin.php',
            'courses.php',
            'profile.php',
            'index.php'
        ];

        window.location.href =
            allowed.includes(data.redirect)
            ? data.redirect
            : 'courses.php';

    } else {

        msg(data.message || t.generic);
    }
}

el('submit').onclick = () => run(async () => {

    console.log('AUTH STEP: START');

    const name = el('name').value.trim();

    if (!loginMode && !name) {
        msg(t.name);
        return;
    }

    if (isPhone()) {

        if (!/^\+7\d{10}$/.test(phone())) {
            msg(t.bad);
            return;
        }

        if (verifier) {
            verifier.clear();
        }

        verifier = new RecaptchaVerifier(
            auth,
            'recaptcha-container',
            {size:'normal'}
        );

        try {

            confirmation =
                await signInWithPhoneNumber(
                    auth,
                    phone(),
                    verifier
                );

            el('smsArea').hidden = false;

            msg(t.sms);

        } catch (e) {

            verifier.clear();
            verifier = null;

            throw e;
        }

        return;
    }

    if (!emailOk()) {
        msg(t.bad);
        return;
    }

    const password = el('password').value;

    if (password.length < 6) {
        msg(t.password);
        return;
    }

    if (
        !loginMode &&
        password !== el('confirmPassword').value
    ) {
        msg(t.mismatch);
        return;
    }

    console.log('AUTH STEP: FIREBASE SIGN IN');

    const result = loginMode

        ? await signInWithEmailAndPassword(
            auth,
            identity(),
            password
        )

        : await createUserWithEmailAndPassword(
            auth,
            identity(),
            password
        );

    console.log('FIREBASE SIGN IN SUCCESS');

    if (!loginMode) {

        await updateProfile(result.user, {
            displayName:name
        });
    }

    if (!result.user.emailVerified) {

        el('verify').hidden = false;

        console.log('AUTH STEP: EMAIL VERIFICATION');

        if (!loginMode) {

            await sendEmailVerification(result.user);

            msg(t.sent);

        } else {

            msg(t.verify);
        }

        return;
    }

    await server(result.user);
});

el('verify').onclick = () => run(async () => {

    if (
        !auth.currentUser ||
        auth.currentUser.email?.toLowerCase()
        !== identity().toLowerCase()
    ) {
        msg(t.verify);
        return;
    }

    await auth.currentUser.reload();

    if (!auth.currentUser.emailVerified) {

        await sendEmailVerification(auth.currentUser);

        msg(t.sent);
        return;
    }

    await server(auth.currentUser);
});

el('confirm').onclick = () => run(async () => {

    if (
        !confirmation ||
        !/^\d{6}$/.test(el('code').value.trim())
    ) {
        msg(t.sms);
        return;
    }

    const result = await confirmation.confirm(
        el('code').value.trim()
    );

    if (!loginMode && !result.user.displayName) {

        await updateProfile(result.user, {
            displayName:el('name').value.trim()
        });
    }

    await server(result.user);
});

el('google').onclick = () => run(async () => {

    console.log('AUTH STEP: GOOGLE');

    const result = await signInWithPopup(
        auth,
        googleProvider
    );

    await server(result.user);
});

el('reset').onclick = () => run(async () => {

    if (!emailOk()) {
        msg(t.bad);
        return;
    }

    try {

        await sendPasswordResetEmail(
            auth,
            identity()
        );

    } catch (e) {

        if (e.code !== 'auth/user-not-found') {
            throw e;
        }
    }

    msg(t.reset);
});

</script>

<?php
require_once __DIR__.'/includes/footer.php';
?>
