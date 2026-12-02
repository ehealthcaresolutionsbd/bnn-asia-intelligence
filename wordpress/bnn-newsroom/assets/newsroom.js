(function () {
	document.querySelectorAll('.bnn-copy').forEach(function (b) {
		b.addEventListener('click', function () {
			var url = b.getAttribute('data-url');
			var done = function () { var t = b.textContent; b.textContent = 'Link copied'; setTimeout(function () { b.textContent = t; }, 1800); };
			if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done); }
			else { var i = document.createElement('input'); i.value = url; document.body.appendChild(i); i.select(); document.execCommand('copy'); i.remove(); done(); }
		});
	});
})();
