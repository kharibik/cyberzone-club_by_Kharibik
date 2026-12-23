async function finishCyberZone() {
    // Only the existing CyberZone page and its original nine frames.
    if (figma.fileKey && figma.fileKey !== 'Q2IVPMfyonyETsX4T2tnnE') throw new Error('Нужен файл CyberZoneByKharibik.');
    const ids = ['11:14','9:2','11:619','17:114','18:1228','19:658','19:1372','19:1957','19:2135'];
    const frames = await Promise.all(ids.map(id => figma.getNodeByIdAsync(id)));
    if (figma.currentPage.id !== '0:1' ||
        frames.some(f => !f || f.type !== 'FRAME' || f.parent.id !== '0:1' || !f.name.includes('CyberZone'))) {
        throw new Error('Откройте Page 1 в исходном файле CyberZoneByKharibik.');
    }
    const mobile = [frames[2], frames[6]];
    const stacks = [];
    for (const screen of mobile) {
        const footer = screen.children.find(n => n.name === 'Подвал');
        const metrics = screen.findOne(n => n.name === 'Mobile Metrics');
        if ([footer, metrics].some(n => !n || n.type !== 'FRAME' || n.layoutMode !== 'VERTICAL') ||
            !footer.children.some(n => n.name === 'Навигация')) throw new Error('Изменилась структура мобильной страницы.');
        stacks.push(footer, metrics);
    }
    const fonts = new Map();
    for (const frame of frames) {
        for (const t of frame.findAllWithCriteria({types: ['TEXT']})) {
            if (t.characters) for (const font of t.getRangeAllFontNames(0, t.characters.length)) fonts.set(font.family + font.style, font);
        }
    }
    await Promise.all(Array.from(fonts.values()).map(f => figma.loadFontAsync(f)));
    const edits = new Set();
    function paint(node, hex, key = 'fills') {
        node[key] = hex ? [{type:'SOLID', color: {
            r: parseInt(hex.slice(0,2),16) / 255,
            g: parseInt(hex.slice(2,4),16) / 255,
            b: parseInt(hex.slice(4,6),16) / 255
        }}] : [];
        edits.add(node.id);
    }
    // Let Auto Layout size the inner columns before measuring the two pages.
    for (const screen of mobile) {
        screen.layoutSizingVertical = 'HUG';
        edits.add(screen.id);
    }
    for (const stack of stacks) {
        if (stack.parent.layoutMode === 'VERTICAL') {
            stack.parent.layoutSizingVertical = 'HUG';
            edits.add(stack.parent.id);
        }
        stack.layoutSizingVertical = 'HUG';
        stack.primaryAxisAlignItems = 'MIN';
        stack.itemSpacing = stack.name === 'Подвал' ? 22 : 0;
        edits.add(stack.id);
        for (const n of stack.children) {
            if (n.type !== 'FRAME' || n.layoutMode === 'NONE') continue;
            n.layoutSizingHorizontal = 'FILL';
            n.layoutSizingVertical = 'HUG';
            edits.add(n.id);
        }
    }
    // Imported icon frames must be transparent. Tint only their vector paths.
    for (const root of frames) {
        const light = root.id.startsWith('19:');
        const greenTint = light ? 'EDF5DC' : '26311C';
        const violetTint = light ? 'EEEAFB' : '29263F';
        const green = light ? '3A570E' : 'C8F946';
        const violet = light ? '5846A9' : 'D1CAFF';
        const main = light ? '151A1E' : 'F4F6FA';
        for (const node of root.findAll(() => true)) {
            if ((node.type === 'INSTANCE' || node.type === 'COMPONENT') && node.name.startsWith('Icon / ')) {
                if (node.fills.length) paint(node, null);
                if (light) {
                    const primary = node.parent.fills && node.parent.fills[0];
                    const onLime = primary && primary.type === 'SOLID' && primary.color.g > .8 && primary.color.b < .5;
                    const ink = onLime ? '151A1E' : (['game','monitor','crown','headphones','burger','bolt','check'].includes(node.name.slice(7)) ? green : main);
                    for (const v of node.findAll(n => n.type === 'VECTOR')) {
                        if (v.strokes.length) paint(v, ink, 'strokes');
                        if (v.fills.some(p => p.visible !== false && p.opacity !== 0)) paint(v,ink);
                    }
                }
            }
            if (node.type !== 'FRAME') continue;
            // Keep the text colour distinct from the original translucent badges.
            if (node.name === 'Весь каталог' && node.parent.name === 'Format Compare Strip') {
                paint(node, greenTint);
                for(const t of node.findAllWithCriteria({types:['TEXT']})) paint(t, t.characters === 'Весь каталог' ? main : green);
            }
            if (['Badge','Club Badge','Вместимость','Вместимость зала','Станция метро','НОВЫЙ СЕЗОН 2026'].includes(node.name) || (node.parent.name === 'Badges' && node.children.some(t => t.type === 'TEXT'))) {
                const purple = /VIP|НОЧЬ/.test(node.name);
                paint(node, purple ? violetTint : greenTint);
                for(const t of node.children) if (t.type === 'TEXT') paint(t, purple ? violet : green);
            }
            if (node.name === 'SVG / tariff_vip' || node.name === 'SVG / slider_night') {
                const vip = node.name.endsWith('tariff_vip');
                for (const shape of node.findAll(n => n.type === 'VECTOR' || n.type === 'RECTANGLE')) {
                    const ratio = shape.width / node.width;
                    if (Math.abs(ratio - (vip ? 200/600 : 210/800)) < .012 && shape.height < node.height * .11) {
                        paint(shape, vip ? violetTint : greenTint);
                    }
                }
            }
            if (light && node.name.startsWith('SVG / ')) {
                if (node.name === 'SVG / tariff_night') paint(node, 'FFFFFF');
                for (const v of node.findAll(n => n.type === 'VECTOR' || n.type === 'RECTANGLE')) {
                    if (v.width < node.width * .92 || v.height < node.height * .8) continue;
                    if (v.fills.some(p => p.type === 'SOLID' && p.color.r < .16 && p.color.g < .17 && p.color.b < .22)) {
                        paint(v, 'FFFFFF');
                    }
                }
            }
        }
    }
    const overflow = [];
    for (const stack of stacks) for (const n of [stack, ...stack.findAll(x => x.type === 'FRAME')]) {
        if (n.layoutMode !== 'NONE' && n.children.some(c => c.y + c.height > n.height + 2)) overflow.push(n.id);
    }
    return {mutatedNodeIds: Array.from(edits), overflow};

}

finishCyberZone().then(result => {
    if (result.overflow.length) {
        figma.closePlugin('Проверьте высоту блоков ' + result.overflow.join(', '));
    } else {
        figma.closePlugin('CyberZone. Изменено слоёв — ' + result.mutatedNodeIds.length);
    }
}).catch(error => figma.closePlugin('CyberZone. ' + error.message));
