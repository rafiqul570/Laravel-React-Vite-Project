// src/config/appConfig.js

const appConfig = {
    debounceTimeout: 750,
    expirationTime: 60 * 60 * 1000,
    
    // --- এই লাইনটি পরিবর্তন করুন ---
    baseurl: "http://127.0.0.1:8000", // 'baseURL' কে 'baseurl' করা হয়েছে
    
    baseurlAPI: "http://127.0.0.1:8000/api",
};

export default appConfig;
