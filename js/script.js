function validasiForm() {
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    if (username === "" || password === "") {
        alert("Username dan Password wajib diisi!");
        return false;
    }
    return true;
}