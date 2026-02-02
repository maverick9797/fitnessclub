function checkMembership(id) {
    fetch('ajax_check_membership.php?id=' + id)
        .then(res => res.text())
        .then(data => alert("Membership Status: " + data));
}

function goBack() {
    window.history.back();
}

