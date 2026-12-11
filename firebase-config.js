import { initializeApp } from "https://www.gstatic.com/firebasejs/11.10.0/firebase-app.js";

import {
    getAuth,
    GoogleAuthProvider,
    RecaptchaVerifier,
    signInWithPhoneNumber,
    signInWithPopup,
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    sendEmailVerification,
    sendPasswordResetEmail,
    signOut
} from "https://www.gstatic.com/firebasejs/11.10.0/firebase-auth.js";

const firebaseConfig = {
    apiKey: "AIzaSyA3wiIVsa70uH0Jc9ptiIDDrbxLHAmB3NY",
    authDomain: "edu-web-c9ebd.firebaseapp.com",
    projectId: "edu-web-c9ebd",
    storageBucket: "edu-web-c9ebd.firebasestorage.app",
    messagingSenderId: "534340046042",
    appId: "1:534340046042:web:3f9c7367cc56e6ae60e9e3",
    measurementId: "G-ZE3XESHQSN"
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const googleProvider = new GoogleAuthProvider();

auth.languageCode = "kk";

export {
    auth,
    googleProvider,
    RecaptchaVerifier,
    signInWithPhoneNumber,
    signInWithPopup,
    createUserWithEmailAndPassword,
    signInWithEmailAndPassword,
    sendEmailVerification,
    sendPasswordResetEmail,
    signOut
};