import appConfig from "../../config/appConfig";
import CryptoJS from "crypto-js";

/**
 * Encrypts and stores a token with an expiration time in localStorage.
 * @param {string} key The key for the localStorage item (e.g., 'token').
 * @param {string} token The JWT token to store.
 */
export function setTokenWithExpiration(key, token) {
    const now = new Date();
    // appConfig.expirationTime is expected to be in milliseconds.
    const expirationTime = now.getTime() + appConfig.expirationTime;

    const keyStr = "sangat-aman-12345"; // Note: This key is visible in client-side code.
    const iv = CryptoJS.lib.WordArray.random(16);
    const encryptedToken = CryptoJS.AES.encrypt(token, keyStr, {
        iv: iv,
    }).toString();

    // Store IV as Base64 to avoid issues with special characters from .toString()
    const item = encryptedToken + "|" + expirationTime + "|" + CryptoJS.enc.Base64.stringify(iv);
    localStorage.setItem(key, item);
}

/**
 * Retrieves and decrypts a token from localStorage if it has not expired.
 * @param {string} key The key for the localStorage item (e.g., 'token').
 * @returns {string|null} The decrypted token or null if not found or expired.
 */
export function getTokenWithExpiration(key) {
    const item = localStorage.getItem(key);

    if (!item) {
        return null;
    }

    const parts = item.split("|");
    if (parts.length !== 3) {
        // Corrupted item, clean up
        localStorage.removeItem(key);
        localStorage.removeItem("role"); // Also remove the role
        return null;
    }

    const encryptedToken = parts[0];
    const expirationTime = parseInt(parts[1], 10);
    const ivStr = parts[2];

    // --- সমাধান ১: প্রথমে মেয়াদ চেক করা ---
    if (expirationTime < new Date().getTime()) {
        // --- সমাধান ২: টোকেন এবং রোল দুটোই মুছে ফেলা ---
        localStorage.removeItem(key);
        localStorage.removeItem("role"); // Very important!
        return null;
    }

    // Only decrypt if the token is not expired
    try {
        const keyStr = "sangat-aman-12345";
        const decryptedToken = CryptoJS.AES.decrypt(encryptedToken, keyStr, {
            iv: CryptoJS.enc.Base64.parse(ivStr), // Parse IV from Base64
        }).toString(CryptoJS.enc.Utf8);

        // If decryption results in an empty string, it's a failure
        if (!decryptedToken) {
            throw new Error("Decryption failed");
        }
        
        return decryptedToken;

    } catch (error) {
        console.error("Token decryption error:", error);
        // If decryption fails, clear the corrupted session data
        localStorage.removeItem(key);
        localStorage.removeItem("role");
        return null;
    }
}

/**
 * Calculates the remaining time for a token's expiration in seconds.
 * @param {string} key The key for the localStorage item.
 * @returns {number|null} Remaining time in seconds, or null.
 */
export function getTokenExpirationTime(key) {
    const item = localStorage.getItem(key);
    if (!item) {
        return null;
    }

    const parts = item.split("|");
    if (parts.length !== 3) {
        return null;
    }
    
    const expirationTime = parseInt(parts[1], 10);
    const now = new Date().getTime();

    const remainingMilliseconds = expirationTime - now;

    return remainingMilliseconds > 0 ? Math.round(remainingMilliseconds / 1000) : null;
}