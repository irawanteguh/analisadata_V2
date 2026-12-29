import * as T from './three.min.js';
import { distance, neuralField } from './neural-field.js';

// The surface travels in depth as well as height. The mouse moves the camera
// and creates a local disturbance without displacing the service labels.
const fieldVertex = `
    uniform float time, ratio, age, power, hover;
    uniform vec3 mouse;
    uniform vec3 focus;
    attribute vec4 trait;
    varying vec4 tint;
    varying float softness;
    void main() {
        vec3 p=position;
        float phase=trait.x;
        float progress=smoothstep(0.,1.9,age+.26+phase*.1-p.x*.00045);
        float w=p.x*.0085+p.z*.009;
        vec2 delta=p.xy-mouse.xy;
        float ripple=hover*(1.-smoothstep(0.,156.,length(delta)));
        p.xy+=delta*ripple*.34;
        p.y+=22.*sin(w-time*.57)+16.*cos(w*1.63+time*.42+p.y*.007);
        p.x+=14.*cos(w*.82+time*.38+p.y*.004);
        p.z+=23.*sin(w+p.y*.005-time*.41);
        p.xy+=vec2(sin(phase*9.),cos(phase*6.))*(1.-progress)*62.;
        float touch=power*(1.-smoothstep(0.,134.,length((p-focus)*vec3(1.,1.,.36))));
        p.z+=55.*touch+28.*ripple;
        float light=pow(.5+.5*cos(w*1.8-time*1.14),5.);
        float layer=smoothstep(-230.,120.,p.z);
        softness=1.-layer;
        vec3 color=mix(vec3(.005,.34,.53),vec3(.0,.75,.70),trait.w);
        color=mix(color,vec3(.08,.91,.84),min(1.,light*.45+touch*.55+ripple*.48));
        tint=vec4(color,trait.z*(.75+.25*layer)*(.86+.14*sin(phase+time))*(.5+.5*progress));
        gl_Position=projectionMatrix*modelViewMatrix*vec4(p,1.);
        gl_PointSize=max(1.2,ratio*(trait.y+touch*2.2+ripple*.66+light*.7+softness*1.15));
    }`;
const fieldFragment = `
    varying vec4 tint;
    varying float softness;
    void main(){
        float r=length(gl_PointCoord-.5)*2.;
        float shape=1.-smoothstep(.46-.4*softness,1.,r);
        gl_FragColor=vec4(tint.rgb,shape*tint.a);
    }`;
const linkVertex = `
    uniform float age;
    attribute vec2 light;
    varying vec4 tint;
    void main(){
        float fade=smoothstep(.15,1.5,age-position.x*.0008);
        vec3 color=mix(vec3(.0,.52,.60),vec3(.0,.74,.73),light.y);
        tint=vec4(color,(light.x+.58*light.y)*fade);
        gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);
    }`;
const linkFragment = `
    varying vec4 tint;
    void main(){gl_FragColor=tint;}`;
const nodeVertex = `
    uniform float ratio, age;
    attribute vec3 light;
    varying float energy, opacity, blur;
    void main(){
        gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);
        opacity=light.y*smoothstep(.05,1.24,age-position.x*.00075);
        energy=light.z;
        blur=smoothstep(1120.,1235.,gl_Position.w)*.94;
        gl_PointSize=(light.x*(1.+blur*.32)+energy*5.)*ratio*4.7;
    }`;
const nodeFragment = `
    varying float energy, opacity, blur;
    void main(){
        vec2 p=(gl_PointCoord-.5)*2.;
        float d=length(p);
        float orb=1.-smoothstep(.17-blur*.15,.23+blur*.12,d);
        float bloom=pow(1.-min(1.,d),3.);
        float spec=1.-smoothstep(.0,.19,length(p+vec2(.058,.073)));
        vec3 col=mix(vec3(.02,.87,.87),vec3(0.,.39,.54),orb);
        col=mix(col,vec3(.04,.87,.82),orb*(.22+spec*.78));
        col=mix(col,vec3(.96,1.,1.),min(1.,spec*spec+.88*energy*orb));
        gl_FragColor=vec4(col,opacity*(1.-blur*.5)*max(orb,bloom*(.65+energy)));
    }`;

export function createNetwork(canvas,onLoss) {
    const context=canvas.getContext('webgl2',{alpha:true,antialias:true,powerPreference:'low-power'});
    if (!context) throw new Error('WebGL2 unavailable');
    const renderer=new T.WebGLRenderer({canvas,context,alpha:true,antialias:true});
    renderer.debug.onShaderError=()=>{throw new Error('Network shader unsupported');};
    const scene=new T.Scene(), field=new T.Group();
    const camera=new T.PerspectiveCamera(Math.atan(290/distance)*360/Math.PI,800/580,1,2100);
    camera.position.z=distance;
    scene.add(field);
    const mobile=canvas.clientWidth<540;
    const count=mobile ? 2950 : (navigator.hardwareConcurrency>=8 ? 14500 : 8100);
    const {flow,traits,nodes,edges}=neuralField(count);
    const uniforms={
        age:{value:0},time:{value:0},ratio:{value:1},
        focus:{value:new T.Vector3()},power:{value:0},
        mouse:{value:new T.Vector3()},hover:{value:0}
    };
    function layer(Type,positions,attribute,values,size,vertexShader,fragmentShader) {
        const geometry=new T.BufferGeometry();
        geometry.setAttribute('position',new T.Float32BufferAttribute(positions,3));
        geometry.setAttribute(attribute,new T.Float32BufferAttribute(values,size));
        const material=new T.ShaderMaterial({vertexShader,fragmentShader,uniforms,
            transparent:true,depthWrite:false,depthTest:false});
        const obj=new Type(geometry,material);
        obj.renderOrder=field.children.length;
        obj.frustumCulled=false;
        field.add(obj);
        return geometry;
    }
    const dust=layer(T.Points,flow,'trait',traits,4,fieldVertex,fieldFragment);
    const lines=layer(T.LineSegments,edges.length*6,'light',edges.length*4,2,linkVertex,linkFragment);
    const rays=edges.filter(e=>e.phase<.13);
    const trailLength=mobile?3:6;
    const total=nodes.length+rays.length*trailLength;
    const sparks=layer(T.Points,total*3,'light',total*3,3,nodeVertex,nodeFragment);
    const points=nodes.map(()=>new T.Vector3());
    const cursor=new T.Vector3(),projection=new T.Vector3();
    const pixelRatio=Math.min(devicePixelRatio,mobile?1.7:2);
    let quality=1, focused=null;

    function resize() {
        const w=canvas.clientWidth,h=canvas.clientHeight;
        renderer.setPixelRatio(pixelRatio*quality);
        renderer.setSize(w,h,false);
        uniforms.ratio.value=Math.max(.67,Math.min(1.6,w/800))*pixelRatio*quality;
    }

    // CPU positions are shared by endpoints, travelling signals and hit testing.
    function draw(age,time,dt,pointer,turn) {
        const k=1-Math.exp(-dt*4);
        uniforms.age.value=age;
        uniforms.time.value=time;
        uniforms.power.value+=((focused?1:0)-uniforms.power.value)*k;
        uniforms.hover.value+=((pointer?1:0)-uniforms.hover.value)*k;
        if(pointer) uniforms.mouse.value.set(400*pointer.x,-290*pointer.y,0);
        cursor.x+=((pointer?.x||0)-cursor.x)*k;
        cursor.y+=((pointer?.y||0)-cursor.y)*k;
        field.rotation.set(.052*Math.sin(turn*.31)+cursor.y*.11,
            .082*Math.sin(turn*.24)+cursor.x*.13,.015*Math.sin(turn*.38));
        const links=lines.attributes, lights=sparks.attributes;
        nodes.forEach(({px,py,z,size,phase},i)=>{
            const step=time*.43+phase;
            const point=points[i].set(px+9*Math.sin(step+py*.01),
                py+13*Math.cos(step+px*.008),z+15*Math.sin(step*1.35));
            const power=focused===point?uniforms.power.value:0;
            point.toArray(lights.position.array,3*i);
            lights.light.setXYZ(i,size*(1+.08*Math.sin(step*2)),.77+.19*Math.cos(step),power);
        });
        if(focused) uniforms.focus.value.copy(focused);
        edges.forEach(({a,b,alpha},i)=>{
            const energy=(points[a]===focused||points[b]===focused)?uniforms.power.value:0;
            const intensity=alpha*(1+.18*Math.sin(time+a));
            points[a].toArray(links.position.array,i*6);
            points[b].toArray(links.position.array,i*6+3);
            links.light.setXY(i*2,intensity,energy);
            links.light.setXY(i*2+1,intensity,energy);
        });
        rays.forEach(({a,b,phase},i)=>{
            const u=(time*(.24+phase)+phase*9)%1;
            for(let j=0;j<trailLength;j++){
                const at=nodes.length+i*trailLength+j;
                const weight=1-j/trailLength;
                const q=Math.max(0,u-j*.028);
                projection.lerpVectors(points[a],points[b],q).toArray(lights.position.array,at*3);
                lights.light.setXYZ(at,1.35,Math.sin(q*Math.PI)*weight,.76*weight);
            }
        });
        for(const attrs of [links,lights]){
            attrs.position.needsUpdate=true;
            attrs.light.needsUpdate=true;
        }
        renderer.render(scene,camera);
    }
    function project(point) {
        projection.copy(point).applyMatrix4(field.matrixWorld).project(camera);
        return {x:(projection.x+1)*400,y:(1-projection.y)*290};
    }
    function nearest(x,y,r=Infinity) {
        let chosen=null,best=r*r;
        for(const point of points){
            const p=project(point);
            const d=(x-p.x)**2+(y-p.y)**2;
            if(d<best){chosen=point;best=d;}
        }
        return chosen;
    }
    resize();
    canvas.addEventListener('webglcontextlost',onLoss,{once:true});
    return {draw,resize,nearest,project,
        landmark(index){return points[index];},
        highlight(point){focused=point;},
        reduce(){
            if(quality<=.64) return;
            quality=Math.max(.64,quality*.8);
            dust.setDrawRange(0,Math.round(flow.length/3*quality));
            resize();
        },
        dispose(){
            canvas.removeEventListener('webglcontextlost',onLoss);
            field.children.forEach(item=>{item.geometry.dispose();item.material.dispose();});
            renderer.dispose();
        }
    };
}
