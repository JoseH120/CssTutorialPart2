<footer class="footer">
    &copy; 2021
</footer>
<script>

    let tab = document.getElementById('aside');
    let content = document.getElementById('content');
    function hideSideTab() {
        if (tab.hasAttribute('hidden')) {
            tab.removeAttribute('hidden');
            content.style.gridColumnStart = '2';
            content.style.gridColumnEnd = '3';
        } else {
            tab.setAttribute('hidden', '');
            content.style.gridColumnStart = '1';
            content.style.gridColumnEnd = '3';
        }
    }

    function LoadContent(path, idcontent, idLink = '') {
        if (idLink != '') document.getElementById(idLink).addEventListener('click', (e) => e.preventDefault());
        var xhr = new XMLHttpRequest();

        xhr.open('GET', './content/' + path, true);

        xhr.onload = function () {
            if (this.status == 200) {
                document.getElementById(idcontent).innerHTML = this.responseText;
            }
        };

        xhr.send();
    }
</script>
</body>

</html>