@php
    $castValue = old('cast', $castValue ?? '');
@endphp

<div class="mb-3 position-relative" data-actor-field>
    <label class="form-label text-secondary small fw-bold">Oyuncu Kadrosu (Virgülle ayır)</label>
    <textarea name="cast" class="form-control bg-dark text-white border-secondary shadow-none mb-2" rows="2" data-cast-textarea>{{ $castValue }}</textarea>

    <div class="input-group input-group-sm">
        <span class="input-group-text bg-dark text-secondary border-secondary">
            <i class="fa-solid fa-user-plus"></i>
        </span>
        <input type="text"
               class="form-control bg-dark text-white border-secondary shadow-none"
               placeholder="Havuzdan oyuncu ara (baş harfini yazın)..."
               autocomplete="off"
               data-actor-search>
    </div>

    <div class="list-group position-absolute w-100 shadow-lg mt-1"
         style="z-index: 1050; display: none; max-height: 210px; overflow-y: auto;"
         data-actor-suggestions></div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = '{{ csrf_token() }}';

    document.querySelectorAll('[data-actor-field]').forEach(function (wrapper) {
        const textarea = wrapper.querySelector('[data-cast-textarea]');
        const searchInput = wrapper.querySelector('[data-actor-search]');
        const suggestions = wrapper.querySelector('[data-actor-suggestions]');
        if (!textarea || !searchInput || !suggestions) return;

        let timer = null;

        function getCurrentNames() {
            return textarea.value
                .split(',')
                .map(s => s.trim())
                .filter(Boolean);
        }

        function appendActor(name) {
            const current = getCurrentNames();
            const exists = current.some(n => n.toLocaleLowerCase('tr') === name.toLocaleLowerCase('tr'));
            if (!exists) {
                current.push(name);
                textarea.value = current.join(', ');
            }
            searchInput.value = '';
            suggestions.style.display = 'none';
            suggestions.innerHTML = '';
            searchInput.focus();
        }

        function deleteFromPool(actor, rowEl) {
            if (!confirm(`"${actor.name}" oyuncusunu havuzdan kalıcı olarak silmek istiyor musunuz?`)) {
                return;
            }

            fetch(`/api/actors/${actor.id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(r => {
                if (r.ok) {
                    rowEl.remove();
                    if (!suggestions.children.length) {
                        suggestions.style.display = 'none';
                    }
                }
            });
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(timer);
            const q = this.value.trim();

            if (!q) {
                suggestions.style.display = 'none';
                suggestions.innerHTML = '';
                return;
            }

            timer = setTimeout(() => {
                fetch(`{{ route('actors.search') }}?q=${encodeURIComponent(q)}`)
                    .then(r => r.ok ? r.json() : [])
                    .then(list => {
                        suggestions.innerHTML = '';
                        if (!Array.isArray(list) || list.length === 0) {
                            suggestions.style.display = 'none';
                            return;
                        }

                        list.forEach(actor => {
                            const row = document.createElement('div');
                            row.className = 'list-group-item bg-dark text-white border-secondary py-1 px-2 small d-flex justify-content-between align-items-center';

                            const selectBtn = document.createElement('button');
                            selectBtn.type = 'button';
                            selectBtn.className = 'btn btn-link text-white text-decoration-none p-0 text-start flex-grow-1 small';
                            selectBtn.textContent = actor.name;
                            selectBtn.addEventListener('click', () => appendActor(actor.name));

                            const delBtn = document.createElement('button');
                            delBtn.type = 'button';
                            delBtn.className = 'btn btn-sm text-danger p-0 ms-2';
                            delBtn.title = 'Havuzdan sil';
                            delBtn.innerHTML = '<i class="fa-solid fa-trash-can"></i>';
                            delBtn.addEventListener('click', (e) => {
                                e.stopPropagation();
                                deleteFromPool(actor, row);
                            });

                            row.appendChild(selectBtn);
                            row.appendChild(delBtn);
                            suggestions.appendChild(row);
                        });

                        suggestions.style.display = 'block';
                    })
                    .catch(() => {
                        suggestions.style.display = 'none';
                    });
            }, 200);
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                suggestions.style.display = 'none';
            }
        });
    });
});
</script>
@endonce