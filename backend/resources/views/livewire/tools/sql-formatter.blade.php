<div x-data="sqlFormatter()" class="mx-auto max-w-5xl">
    <div>
        <h2 class="text-lg font-semibold tracking-tight text-stone-950">Formateador SQL</h2>
        <p class="mt-1 text-sm text-stone-500">Organiza consultas SQL con dialecto, sangría y estilo de palabras clave configurables.</p>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <div class="space-y-4 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="sql-dialect" class="field-label">Dialecto</label>
                    <select id="sql-dialect" x-model="dialect" class="field-input">
                        <option value="sql">SQL estándar</option>
                        <option value="postgresql">PostgreSQL</option>
                        <option value="mysql">MySQL</option>
                        <option value="mariadb">MariaDB</option>
                        <option value="sqlite">SQLite</option>
                        <option value="transactsql">SQL Server</option>
                        <option value="plsql">Oracle PL/SQL</option>
                        <option value="bigquery">BigQuery</option>
                        <option value="snowflake">Snowflake</option>
                        <option value="redshift">Redshift</option>
                    </select>
                </div>
                <div>
                    <label for="sql-indent" class="field-label">Sangría</label>
                    <select id="sql-indent" x-model="indent" class="field-input">
                        <option value="2">2 espacios</option>
                        <option value="4">4 espacios</option>
                    </select>
                </div>
                <div>
                    <label for="sql-case" class="field-label">Palabras clave</label>
                    <select id="sql-case" x-model="keywordCase" class="field-input">
                        <option value="upper">MAYÚSCULAS</option>
                        <option value="lower">minúsculas</option>
                        <option value="preserve">Como están</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="sql-input" class="field-label">Consulta SQL</label>
                <textarea id="sql-input" rows="14" x-model="sql" spellcheck="false" placeholder="SELECT id, nombre FROM usuarios WHERE activo = true;" class="field-input min-h-[18rem] resize-y font-mono text-sm leading-6"></textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="button" class="btn-dark" x-on:click="format()" x-bind:disabled="formatting">
                    <x-ui.icon name="sparkles" class="h-4 w-4"/>
                    <span x-text="formatting ? 'Formateando...' : 'Formatear SQL'"></span>
                </button>
                <button type="button" class="btn-ghost" x-on:click="loadExample()">Ejemplo</button>
                <button type="button" class="btn-ghost" x-on:click="clear()">Limpiar</button>
            </div>
        </div>

        <div class="rounded-2xl bg-stone-950 p-5 text-stone-100 shadow-lg sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-300">SQL formateado</p>
                <button type="button" class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-semibold text-stone-200 transition hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40" x-on:click="copy()" x-bind:disabled="! output || !! error" x-text="copied ? 'Copiado' : 'Copiar'"></button>
            </div>

            <p x-show="error" x-cloak x-text="error" class="mt-4 rounded-xl border border-rose-400/20 bg-rose-400/10 px-4 py-3 text-sm font-medium text-rose-200"></p>

            <template x-if="! error && ! output">
                <div class="mt-6 flex flex-col items-center justify-center rounded-xl border border-dashed border-white/15 px-6 py-10 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/5 text-amber-300"><x-ui.icon name="code-bracket" class="h-6 w-6"/></span>
                    <p class="mt-4 text-sm font-semibold text-white">Tu consulta formateada aparecerá aquí</p>
                    <p class="mt-1.5 text-xs text-stone-400">Escribe SQL a la izquierda y pulsa Formatear SQL.</p>
                </div>
            </template>

            <pre x-show="output && ! error" x-cloak x-text="output" class="mt-4 max-h-[30rem] overflow-auto whitespace-pre-wrap break-words rounded-xl border border-white/10 bg-white/[0.03] p-4 font-mono text-xs leading-6 text-stone-200"></pre>
        </div>
    </div>

    <p class="mt-4 flex items-center gap-2 text-xs text-stone-500">
        <x-ui.icon name="shield-check" class="h-4 w-4 text-emerald-500"/>
        El formateo se realiza en tu navegador y no se guarda la consulta.
    </p>
</div>
