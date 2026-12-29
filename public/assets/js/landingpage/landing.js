import { anchors, drawStill } from './neural-field.js';

const root = document.querySelector('.lp-visual');
const canvas = root.querySelector('.lp-scene');
const stillCanvas = root.querySelector('.lp-fallback');
const links = document.querySelector('#lp-links');
const toggle = document.querySelector('.lp-toggle');
const catalog = document.querySelector('.lp-catalog');
const motion = document.querySelector('.lp-motion');
const tooltip = root.querySelector('.lp-tip');
const reduce = matchMedia('(prefers-reduced-motion: reduce)');
function decorateFooter(section) {
    const sparks=document.createElement('div');
    sparks.className='lp-pollen';
    sparks.setAttribute('aria-hidden','true');
    for(let i=0;i<42;i++){
        const spark=document.createElement('i');
        const x=(i*31.72)%100;
        if(x>23 && x<77) continue;
        spark.style.cssText='left:'+x+'%;top:'+(i*17.12)%100+'%;opacity:'+
            (.22+i%4*.1)+';animation-delay:-'+i*.57+'s;scale:'+(.45+i%5*.18);
        sparks.append(spark);
    }
    section.append(sparks);
}
decorateFooter(document.querySelector('.lp-close'));
const names = Array.from(catalog.querySelectorAll('li'),item=>({name:item.textContent,icon:item.dataset.glyph}));

function menu(open) {
    links.classList.toggle('lp-open',open);
    toggle.setAttribute('aria-expanded',String(open));
}
toggle.addEventListener('click',()=>menu(!links.classList.contains('lp-open')));
document.addEventListener('click',event=>{
    if (!toggle.contains(event.target)) menu(false);
    if (!catalog.contains(event.target)) catalog.open=false;
    if (!root.contains(event.target)) clearSelection();
});
document.addEventListener('keydown',event=>{
    if (event.key!=='Escape') return;
    if (catalog.open) {catalog.open=false;catalog.querySelector('summary').focus();}
    if (links.classList.contains('lp-open')) {menu(false);toggle.focus();}
    clearSelection();
});
const access=document.getElementById('access');
document.querySelectorAll('[data-access]').forEach(link=>link.addEventListener('click',event=>{
    if (!access?.showModal) return;
    event.preventDefault();
    access.showModal();
}));
access?.addEventListener('click',e=>{
    if(e.target!==access) return;
    const r=access.getBoundingClientRect();
    if(e.clientX<r.left || e.clientX>r.right || e.clientY<r.top || e.clientY>r.bottom) access.close();
});
const sections=['home','overview','capabilities'].map(id=>document.getElementById(id));
let previous;
function markActive(){
    const active=sections.filter(el=>el.getBoundingClientRect().top<=innerHeight*.32).pop() || sections[0];
    if(active===previous) return;
    previous=active;
    for(const link of links.children){
        if(link.hash==='#'+active.id) link.setAttribute('aria-current','location');
        else link.removeAttribute('aria-current');
    }
}
markActive();
addEventListener('scroll',markActive,{passive:true});
const reveal=new IntersectionObserver(entries=>entries.forEach(entry=>{
    if(!entry.isIntersecting) return;
    entry.target.classList.add('lp-reveal');
    reveal.unobserve(entry.target);
}),{threshold:.08});
document.querySelectorAll('[data-reveal]').forEach(el=>reveal.observe(el));

// Leaders stay in screen space while endpoints follow the rotating field.
const wireLayer=root.querySelector('.lp-wires');
const svgNS='http://www.w3.org/2000/svg';
function svg(parent,tag,attrs={}) {
    const el=document.createElementNS(svgNS,tag);
    Object.entries(attrs).forEach(([k,v])=>el.setAttribute(k,v));
    parent.append(el);
    return el;
}
const slots=Array.from(root.querySelectorAll('.lp-node'),(button,i)=>{
    const group=svg(wireLayer,'g');
    const line=svg(group,'path');
    const dot=svg(group,'circle',{r:5.3});
    const pulse=svg(group,'circle',{r:3.4,class:'lp-wire-pulse'});
    return {button,group,line,dot,pulse,anchor:anchors[i],id:i,mesh:null,item:names[i]};
});
let view=null,visible=true,paused=false,frameId=0,t=0,turn=0,last=0,lag=0,samples=0,ready=false;
let pointer=null,selected=null,targetPoint=null,pinned=false,lastWire=0,cycleAt=5;
const still=()=>reduce.matches||paused;
const positioned=(el,x,y)=>{el.setAttribute('cx',x.toFixed(1));el.setAttribute('cy',y.toFixed(1));};
function layout(){
    view?.resize();
    const w=root.clientWidth,h=root.clientHeight;
    for(const slot of slots){
        const el=slot.button;
        const show=el.offsetWidth>0;
        if(slot.show!==show){
            slot.show=show;
            queue=[];
            order=[];
        }
        slot.group.style.display=slot.show?'':'none';
        if (!slot.show) continue;
        slot.cx=el.offsetLeft/w*800;
        slot.cy=el.offsetTop/h*580;
        slot.mesh=view?.landmark(slot.id);
    }
    if(selected && !selected.show) clearSelection();
    drawWires();
}
function drawWires(){
    for(const s of slots){
        if(!s.show) continue;
        const p=s.mesh?view.project(s.mesh):{x:s.anchor[0],y:s.anchor[1]};
        const {x,y}=p;
        const dx=s.cx-x, dy=s.cy-y;
        s.line.setAttribute('d',`M${x.toFixed(1)} ${y.toFixed(1)} L${s.cx} ${s.cy}`);
        positioned(s.dot,x,y);
        let q=(t*.3+s.id*.31)%1;
        if(s===selected || s.id%2) q=1-q;
        positioned(s.pulse,x+dx*q,y+dy*q);
    }
    if(targetPoint) moveTip(view.project(targetPoint));
}
function moveTip(p) {
    const inset=(tooltip.offsetWidth/2+6)/root.clientWidth*100;
    tooltip.style.left=Math.max(inset,Math.min(100-inset,p.x/8))+'%';
    tooltip.style.top=Math.max(16,p.y/5.8)+'%';
}
function choose(slot,point=null,lock=false) {
    selected=slot;
    targetPoint=point;
    pinned=lock;
    for(const s of slots){
        s.group.classList.toggle('lp-wire-active',s===slot);
        s.button.setAttribute('aria-pressed',String(s===slot));
    }
    view?.highlight(point || slot?.mesh);
    tooltip.hidden=!point;
    if(point){
        tooltip.textContent=slot.button.textContent.trim();
        moveTip(view.project(point));
    }
    if(still() && view){
        view.draw(5,t,1,null,turn);
        drawWires();
    }
}
function clearSelection(){choose(null);pointer=null;}
for(const s of slots){
    s.button.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse') choose(s);});
    s.button.addEventListener('pointerleave',e=>{if(e.pointerType==='mouse' && !pinned) clearSelection();});
    s.button.addEventListener('focus',()=>choose(s));
    s.button.addEventListener('blur',()=>{if(selected===s && !pinned) clearSelection();});
    s.button.addEventListener('click',()=>choose(pinned && selected===s?null:s,null,!(pinned && selected===s)));
}
function pick(event,lock) {
    if(!view || t<1.15) {if(lock) clearSelection();return;}
    const box=canvas.getBoundingClientRect();
    const x=800*(event.clientX-box.left)/box.width,y=580*(event.clientY-box.top)/box.height;
    const point=view.nearest(x,y,lock?40:20);
    if(!point){if(targetPoint||lock) choose(null);return;}
    const closest=slots.filter(s=>s.show).sort((a,b)=>
        point.distanceToSquared(a.mesh)-point.distanceToSquared(b.mesh))[0];
    if(closest && (point!==targetPoint || lock)) choose(closest,point,lock);
}
let pickedAt=0;
root.addEventListener('pointermove',e=>{
    if(e.pointerType!=='mouse'||pinned) return;
    const rect=root.getBoundingClientRect();
    pointer={x:2*(e.clientX-rect.left)/rect.width-1,y:2*(e.clientY-rect.top)/rect.height-1};
    if(e.target===canvas && performance.now()-pickedAt>50){
        pick(e,false);pickedAt=performance.now();
    }
});
root.addEventListener('pointerleave',e=>{if(e.pointerType==='mouse') clearSelection();});
canvas.addEventListener('click',e=>pick(e,true));
const shuffle=items=>{
    for(let i=items.length-1;i>0;i--){
        const j=Math.floor(Math.random()*(i+1));
        [items[i],items[j]]=[items[j],items[i]];
    }
    return items;
};
let queue=[],order=[];
function setService(slot,item){
    slot.item=item;
    slot.button.querySelector('span').textContent=item.name;
    slot.button.querySelector('use').setAttribute('href','#lp-'+item.icon);
}
function cycle(){
    const active=slots.filter(s=>s.show);
    if(!active.length||selected||catalog.open||document.activeElement.matches('.lp-node')) return;
    if(!order.length) order=shuffle([...active]);
    const slot=order.pop();
    if(!slot.show) return;
    if(!queue.length) queue=shuffle(names.filter(item=>!active.some(s=>s.item===item)));
    const next=queue[queue.length-1];
    if(!next) return;
    slot.button.classList.add('lp-changing');
    setTimeout(()=>{
        if(queue.length && !still() && !selected && visible && !document.hidden && !slot.button.matches(':focus')){
            // Swap with a hidden slot so rotating a phone cannot reveal a duplicate.
            const hidden=slots.find(s=>!s.show && s.item===next);
            if(hidden) setService(hidden,slot.item);
            setService(slot,queue.pop());
        }
        slot.button.classList.remove('lp-changing');
    },330);
}
function frame(now){
    frameId=0;
    if(!visible || document.hidden || still()) return;
    const elapsed=last?(now-last)/1000:0;
    const dt=Math.min(.1,elapsed);
    last=now;
    t+=Math.min(.35,elapsed);
    turn+=dt*(selected ? .18 : 1);
    if(view){
        view.draw(t,t,dt,pointer,turn);
        if(!ready){
            root.classList.toggle('lp-active',t>.85);
            for(const s of slots) if(t>1.12+s.id*.28) s.button.classList.add('lp-discovered');
            if(t>2.85){ready=true;root.classList.remove('lp-forming');}
        }
        if(t>4 && elapsed>0 && elapsed<.25){
            lag+=elapsed;
            if(++samples===60){
                if(lag>1.8) view.reduce();
                lag=samples=0;
            }
        }
    }
    if(now-lastWire>33){drawWires();lastWire=now;}
    if(t>=cycleAt){cycle();cycleAt=t+4.6;}
    frameId=requestAnimationFrame(frame);
}
function sync(){
    cancelAnimationFrame(frameId);
    last=0;
    motion.hidden=reduce.matches;
    motion.title=paused?'Resume motion':'Pause motion';
    motion.setAttribute('aria-label',motion.title);
    document.body.classList.toggle('lp-paused',still()||document.hidden);
    root.classList.toggle('lp-sleep',!visible);
    if(still()){
        t=Math.max(t,2.85);
        ready=true;
        root.classList.remove('lp-forming');
        view?.draw(5,t,1,null,turn);
        drawWires();
    }else if(visible && !document.hidden) frameId=requestAnimationFrame(frame);
}
motion.addEventListener('click',()=>{paused=!paused;sync();});
reduce.addEventListener('change',()=>{
    if(!reduce.matches && !view && !root.classList.contains('is-booting')) start();
    else sync();
});
document.addEventListener('visibilitychange',sync);
const resize=new ResizeObserver(()=>{layout();sync();});
resize.observe(root);
const visibility=new IntersectionObserver(entries=>{
    visible=entries[0].isIntersecting;
    sync();
});
visibility.observe(root);
function fallback(){
    root.classList.remove('is-booting','lp-forming','lp-live');
    drawStill(stillCanvas);
    view?.dispose();
    view=null;
    clearSelection();
    layout();
    sync();
}
async function start(){
    layout();
    if(reduce.matches){fallback();return;}
    root.classList.add('is-booting');
    const loading=setTimeout(()=>{
        root.classList.remove('is-booting');
        drawStill(stillCanvas);
    },2500);
    try{
        const {createNetwork}=await import('./particle-network.js');
        view=createNetwork(canvas,fallback);
        clearTimeout(loading);
        const late=ready || !root.classList.contains('is-booting');
        t=late?5:0;
        view.draw(t,t,0,null,0);
        root.classList.remove('is-booting');
        root.classList.add('lp-live');
        root.classList.toggle('lp-forming',!late);
        layout();
        sync();
    }catch(error){
        clearTimeout(loading);
        console.warn('Using static particle network.',error);
        fallback();
    }
}
addEventListener('pagehide',event=>{
    cancelAnimationFrame(frameId);
    if(!event.persisted){
        view?.dispose();
        resize.disconnect();
        visibility.disconnect();
        reveal.disconnect();
    }
});
addEventListener('pageshow',event=>{if(event.persisted) sync();});
start();
