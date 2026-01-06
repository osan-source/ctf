
const params = new URLSearchParams(window.location.search);
const redirectTo = params.get("redirect_to");

if (redirectTo && noJsProtocol(redirectTo)) {
    window.location.href = redirectTo;
}

function noJsProtocol(x) {
    x = x.trim().toLowerCase();

    if (!x.startsWith("javascript:")) {
        return false;
    } 
    else if (!x.startsWith("data:")) {
        return false;
    } 
    else {
        return true;
    }
}

