// Coordinates in the 800 × 580 artboard, with positive depth toward the viewer.
export const anchors = [[231,196],[490,123],[327,402],[609,360]];
export const distance = 1100;

export function neuralField(count) {
    let seed = 89111;
    const random = () => (seed = (Math.imul(1664525,seed) + 1013904223) >>> 0) / 4294967296;
    const range = n => (random() * 2 - 1) * n;
    const flow = [], traits = [], nodes = [], edges = [];
    const mobile = count < 4000;

    // Two folds of a travelling surface. Sample across the flow first so dropping
    // later rows under load never cuts off one end of the wave.
    function strand(u, v, layer, drift) {
        const theta = 7.35*u + .12;
        const scatter = drift ? random() ** 2 * 135 : .44;
        const x = u*800 + range(scatter*.72);
        const y = layer ?
            297 + 83*Math.cos(6.4*u+.66*v) - 65*v + 32*Math.sin(11*u+v) :
            299 + 116*Math.sin(theta+1.07*v) + 51*v*Math.cos(4*u-.4) + 28*v*v*Math.sin(theta*1.65-.5);
        const z = 93*v + 28*Math.sin(theta*1.25+v) - 108*layer + range(scatter);
        flow.push(x-400,290-y+range(scatter),z);
        // Phase, particle diameter, opacity and color blend.
        traits.push(range(3.14), drift ? 1 + 5*random()**3 : 1.35 + random()*1.45 + v*.48,
            drift ? .11+random()*.58 : (layer ? .32 : .65) + .14*v + range(.12),
            Math.min(1,Math.max(0,.43+.38*Math.sin(theta+v*2.2)+range(.16)+layer*.18)));
    }
    const cols = mobile ? 111 : 222;
    const rows = Math.floor(count*.79 / cols);
    for(let row=0; row<rows; row++){
        const layer = row%5===1 ? 1 : 0;
        const v = 2*((.5 + row*.61803398875)%1)-1;
        for(let j=0; j<cols; j++) strand(1.18*(j+row%2*.5)/cols-.06,v,layer,false);
        for(let j=0; j<cols*.26; j++) strand(random()*1.12,range(1),layer,true);
    }

    // A blue-noise distribution keeps the foreground connections distinct.
    // Keep the first four landmarks stable for screen-space service labels.
    function add(x,y,z,size){
        const scale = 1-z/distance;
        nodes.push({x,y,z,px:(x-400)*scale,py:(290-y)*scale,size,phase:range(3.14)});
    }
    for(const [x,y] of anchors) add(x,y,60,12);
    const amount = mobile ? 54 : 89;
    for(let attempt=0; attempt<1800 && nodes.length<amount; attempt++){
        const x=range(406)+460, y=range(257)+282;
        if(Math.hypot((x-475)/480,(y-280)/263)>1 || y<34 || y>535) continue;
        if(nodes.some(p=>(p.x-x)**2+(p.y-y)**2 < (mobile?48:35)**2)) continue;
        const z=range(135);
        add(x,y,z,3.2+random()**2.65*11+z*.013);
    }
    const maxDist = mobile ? 175 : 150;
    const seen = new Set();
    nodes.forEach((node,i)=>{
        const near = [];
        nodes.forEach((p,j)=>{
            if(i===j) return;
            const d=Math.hypot(node.x-p.x,node.y-p.y,(node.z-p.z)*.24);
            if(d<maxDist) near.push({j,d});
        });
        near.sort((a,b)=>a.d-b.d);
        for(const {j,d} of near.slice(0,i<4?6:3+Math.floor(random()*3))){
            const key = Math.min(i,j)*amount + Math.max(i,j);
            if(seen.has(key)) continue;
            seen.add(key);
            edges.push({a:i,b:j,alpha:.11+.32*(1-d/maxDist),phase:random()});
        }
    });
    return {flow,traits,nodes,edges};
}

// Same geometry, rendered once when motion is reduced or WebGL is unavailable.
export function drawStill(canvas) {
    const ctx=canvas.getContext('2d');
    if(!ctx) return;
    const {flow,traits,nodes,edges}=neuralField(9400);
    ctx.setTransform(canvas.width/800,0,0,canvas.height/580,0,0);
    ctx.clearRect(0,0,800,580);
    function dot(x,y,r){
        ctx.beginPath();
        ctx.arc(x,y,r,0,Math.PI*2);
        ctx.fill();
    }
    for(let i=0,k=0;i<flow.length;i+=3,k+=4){
        const scale=distance/(distance-flow[i+2]);
        ctx.fillStyle=traits[k+3]>.5 ? '#00b5b5' : '#007896';
        ctx.globalAlpha=traits[k+2];
        dot(400+flow[i]*scale,290-flow[i+1]*scale,traits[k+1]*.5);
    }
    ctx.strokeStyle='#008f9e';
    ctx.lineWidth=1;
    for(const {a,b,alpha} of edges){
        ctx.globalAlpha=alpha;
        ctx.beginPath();
        ctx.moveTo(nodes[a].x,nodes[a].y);
        ctx.lineTo(nodes[b].x,nodes[b].y);
        ctx.stroke();
    }
    ctx.globalAlpha=1;
    for(const {x,y,size} of nodes){
        ctx.fillStyle='#00c5c222';
        dot(x,y,size*1.4);
        ctx.fillStyle='#00a3ac';
        dot(x,y,size*.53);
        ctx.fillStyle='#b5fffc';
        dot(x-size*.1,y-size*.1,size*.21);
    }
}
