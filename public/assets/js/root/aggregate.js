(() => {
    function create({ groupBy = [], metrics = { count: { op: 'count' } }, where = () => true } = {}) {
        const groups = new Map();
        const keys = Array.isArray(groupBy) ? groupBy : [groupBy];
        const specs = Object.entries(metrics);
        for (const [, spec] of specs) {
            if (!['count', 'sum', 'avg', 'min', 'max', 'distinct'].includes(spec.op)) {
                throw new Error('Operasi agregasi tidak dikenal.');
            }
        }
        return {
            add(rows) {
                for (const row of rows) {
                    if (!where(row)) {
                        continue;
                    }
                    const values = keys.map(key => typeof key === 'function' ? key(row) : row[key] ?? null);
                    const key = JSON.stringify(values);
                    if (!groups.has(key)) {
                        groups.set(key, { dimensions: values, states: specs.map(([, spec]) => ({ value: spec.op === 'distinct' ? new Set() : null, count: 0 })) });
                    }
                    const group = groups.get(key);
                    specs.forEach(([, spec], index) => {
                        const state = group.states[index];
                        const raw = typeof spec.field === 'function' ? spec.field(row) : row[spec.field];
                        if (spec.op === 'count') {
                            state.value = (state.value || 0) + 1;
                        } else if (spec.op === 'distinct') {
                            if (raw !== null && raw !== undefined) {
                                state.value.add(JSON.stringify(raw));
                            }
                        } else if (raw !== null && raw !== undefined && raw !== '' && Number.isFinite(Number(raw))) {
                            const value = Number(raw);
                            state.count++;
                            if (spec.op === 'sum' || spec.op === 'avg') {
                                state.value = (state.value || 0) + value;
                            } else if (spec.op === 'min') {
                                state.value = state.value === null ? value : Math.min(state.value, value);
                            } else {
                                state.value = state.value === null ? value : Math.max(state.value, value);
                            }
                        }
                    });
                }
                return this;
            },
            result() {
                return [...groups.values()].map(group => {
                    const result = { dimensions: group.dimensions };
                    keys.forEach((key, index) => {
                        if (typeof key === 'string') {
                            result[key] = group.dimensions[index];
                        }
                    });
                    specs.forEach(([name, spec], index) => {
                        const state = group.states[index];
                        result[name] = spec.op === 'distinct' ? state.value.size : spec.op === 'avg' ? (state.count ? state.value / state.count : null) : state.value ?? (['sum', 'count'].includes(spec.op) ? 0 : null);
                    });
                    return result;
                });
            },
            clear() {
                groups.clear();
            }
        };
    }
    window.AppAggregate = Object.freeze({ create, aggregate: (rows, options) => create(options).add(rows).result() });
})();
