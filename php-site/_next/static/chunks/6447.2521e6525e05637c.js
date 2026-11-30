"use strict";(self.webpackChunk_N_E=self.webpackChunk_N_E||[]).push([[6447],{31387:(e,t,n)=>{n.d(t,{b:()=>i});var r=n(29625);function i(e,t,n,i){var o;return(o=class extends r.ShaderMaterial{constructor(o){for(const i in super({vertexShader:t,fragmentShader:n,...o}),e)this.uniforms[i]=new r.Uniform(e[i]),Object.defineProperty(this,i,{get(){return this.uniforms[i].value},set(e){this.uniforms[i].value=e}});this.uniforms=r.UniformsUtils.clone(this.uniforms),null==i||i(this)}}).key=r.MathUtils.generateUUID(),o}},86275:(e,t,n)=>{n.d(t,{Hl:()=>f});var r=n(15692),i=n(12115),o=n(29625);function l(e,t){let n;return(...r)=>{window.clearTimeout(n),n=window.setTimeout(()=>e(...r),t)}}let s=["x","y","top","bottom","left","right","width","height"];var u=n(94400),c=n(95155);function a({ref:e,children:t,fallback:n,resize:u,style:f,gl:d,events:v=r.f,eventSource:h,eventPrefix:m,shadows:p,linear:y,flat:b,legacy:g,orthographic:w,frameloop:x,dpr:E,performance:C,raycaster:S,camera:j,scene:z,onPointerMissed:k,onCreated:M,...R}){i.useMemo(()=>(0,r.e)(o),[]);let L=(0,r.u)(),[A,T]=function({debounce:e,scroll:t,polyfill:n,offsetSize:r}={debounce:0,scroll:!1,offsetSize:!1}){var o,u,c;let a=n||("u"<typeof window?class{}:window.ResizeObserver);if(!a)throw Error("This browser does not support ResizeObserver out of the box. See: https://github.com/react-spring/react-use-measure/#resize-observer-polyfills");let[f,d]=(0,i.useState)({left:0,top:0,width:0,height:0,bottom:0,right:0,x:0,y:0}),v=(0,i.useRef)({element:null,scrollContainers:null,resizeObserver:null,lastBounds:f,orientationHandler:null}),h=e?"number"==typeof e?e:e.scroll:null,m=e?"number"==typeof e?e:e.resize:null,p=(0,i.useRef)(!1);(0,i.useEffect)(()=>(p.current=!0,()=>void(p.current=!1)));let[y,b,g]=(0,i.useMemo)(()=>{let e=()=>{let e,t;if(!v.current.element)return;let{left:n,top:i,width:o,height:l,bottom:u,right:c,x:a,y:f}=v.current.element.getBoundingClientRect(),h={left:n,top:i,width:o,height:l,bottom:u,right:c,x:a,y:f};v.current.element instanceof HTMLElement&&r&&(h.height=v.current.element.offsetHeight,h.width=v.current.element.offsetWidth),Object.freeze(h),p.current&&(e=v.current.lastBounds,t=h,!s.every(n=>e[n]===t[n]))&&d(v.current.lastBounds=h)};return[e,m?l(e,m):e,h?l(e,h):e]},[d,r,h,m]);function w(){v.current.scrollContainers&&(v.current.scrollContainers.forEach(e=>e.removeEventListener("scroll",g,!0)),v.current.scrollContainers=null),v.current.resizeObserver&&(v.current.resizeObserver.disconnect(),v.current.resizeObserver=null),v.current.orientationHandler&&("orientation"in screen&&"removeEventListener"in screen.orientation?screen.orientation.removeEventListener("change",v.current.orientationHandler):"onorientationchange"in window&&window.removeEventListener("orientationchange",v.current.orientationHandler))}function x(){v.current.element&&(v.current.resizeObserver=new a(g),v.current.resizeObserver.observe(v.current.element),t&&v.current.scrollContainers&&v.current.scrollContainers.forEach(e=>e.addEventListener("scroll",g,{capture:!0,passive:!0})),v.current.orientationHandler=()=>{g()},"orientation"in screen&&"addEventListener"in screen.orientation?screen.orientation.addEventListener("change",v.current.orientationHandler):"onorientationchange"in window&&window.addEventListener("orientationchange",v.current.orientationHandler))}return o=g,u=!!t,(0,i.useEffect)(()=>{if(u)return window.addEventListener("scroll",o,{capture:!0,passive:!0}),()=>void window.removeEventListener("scroll",o,!0)},[o,u]),c=b,(0,i.useEffect)(()=>(window.addEventListener("resize",c),()=>void window.removeEventListener("resize",c)),[c]),(0,i.useEffect)(()=>{w(),x()},[t,g,b]),(0,i.useEffect)(()=>w,[]),[e=>{e&&e!==v.current.element&&(w(),v.current.element=e,v.current.scrollContainers=function e(t){let n=[];if(!t||t===document.body)return n;let{overflow:r,overflowX:i,overflowY:o}=window.getComputedStyle(t);return[r,i,o].some(e=>"auto"===e||"scroll"===e)&&n.push(t),[...n,...e(t.parentElement)]}(e),x())},f,y]}({scroll:!0,debounce:{scroll:50,resize:0},...u}),F=i.useRef(null),H=i.useRef(null);i.useImperativeHandle(e,()=>F.current);let U=(0,r.a)(k),I=i.useCallback(e=>null==U.current?void 0:U.current(e),[U]),[N,P]=i.useState(!1),[O,_]=i.useState(!1);if(N)throw N;if(O)throw O;let B=i.useRef(null),[D,q]=(0,r.b)(),$=i.useRef(null),V=()=>h?(0,r.i)(h)?h.current:h:H.current;i.useInsertionEffect(()=>()=>{let e=B.current;B.current=null,null==e||e.unmount()},[]),(0,r.c)(()=>{let e=F.current;T.width>0&&T.height>0&&e&&(B.current||(B.current=(0,r.d)(e)),B.current.configure({gl:d,scene:z,events:v,shadows:p,linear:y,flat:b,legacy:g,orthographic:w,frameloop:x,dpr:E,performance:C,raycaster:S,camera:j,size:T,onPointerMissed:I,onCreated:e=>{var t;$.current=e,null==e.events.connect||e.events.connect(null!=(t=V())?t:H.current),m&&e.setEvents({compute:(e,t)=>{let n=e[m+"X"],r=e[m+"Y"];t.pointer.set(n/t.size.width*2-1,-(2*(r/t.size.height))+1),t.raycaster.setFromCamera(t.pointer,t.camera)}}),null==M||M(e)}}).catch(_),"fulfilled"===B.current.ready.status?B.current.render((0,c.jsx)(L,{children:(0,c.jsx)(r.E,{set:_,children:(0,c.jsx)(i.Suspense,{fallback:(0,c.jsx)(r.B,{set:P}),children:null!=t?t:null})})})):"pending"===B.current.ready.status&&q(B.current.ready))}),i.useEffect(()=>{var e;let t=null==(e=$.current)?void 0:e.get(),n=V();t&&n&&t.events.connected!==n&&(null==t.events.connect||t.events.connect(n))}),i.useEffect(()=>{let e=F.current;return()=>{var t;e.isConnected||null==(t=B.current)||t.unmount()}},[]);let G=h?"none":"auto";return(0,c.jsxs)("div",{ref:H,style:{position:"relative",width:"100%",height:"100%",overflow:"hidden",pointerEvents:G,...f},...R,children:[(0,c.jsx)("div",{ref:A,style:{width:"100%",height:"100%"},children:(0,c.jsx)("canvas",{ref:F,style:{display:"block"},children:n})}),D]})}function f(e){return(0,c.jsx)(u.Af,{children:(0,c.jsx)(a,{...e})})}n(88745)},86447:(e,t,n)=>{n.r(t),n.d(t,{default:()=>x});var r=n(95155),i=n(12115),o=n(86275),l=n(15692);let s=(0,i.createContext)(null);function u({iterations:e=10,ms:t=250,threshold:n=.75,step:r=.1,factor:o=.5,flipflops:c=1/0,bounds:a=e=>e>100?[60,100]:[40,60],onIncline:f,onDecline:d,onChange:v,onFallback:h,children:m}){let[p,y]=(0,i.useState)(()=>({fps:0,index:0,factor:o,flipped:0,refreshrate:0,fallback:!1,frames:[],averages:[],subscriptions:new Map,subscribe:e=>{let t=Symbol();return p.subscriptions.set(t,e.current),()=>void p.subscriptions.delete(t)}})),b=0;return(0,l.F)(()=>{let{frames:i,averages:o}=p;if(!p.fallback&&o.length<e){i.push(performance.now());let l=i[i.length-1]-i[0];if(l>=t){if(p.fps=Math.round(i.length/l*1e3)/1,p.refreshrate=Math.max(p.refreshrate,p.fps),o[p.index++%e]=p.fps,o.length===e){let[t,i]=a(p.refreshrate),l=o.filter(e=>e>=i),s=o.filter(e=>e<t);l.length>e*n&&(p.factor=Math.min(1,p.factor+r),p.flipped++,f&&f(p),p.subscriptions.forEach(e=>e.onIncline&&e.onIncline(p))),s.length>e*n&&(p.factor=Math.max(0,p.factor-r),p.flipped++,d&&d(p),p.subscriptions.forEach(e=>e.onDecline&&e.onDecline(p))),b!==p.factor&&(b=p.factor,v&&v(p),p.subscriptions.forEach(e=>e.onChange&&e.onChange(p))),p.flipped>c&&!p.fallback&&(p.fallback=!0,h&&h(p),p.subscriptions.forEach(e=>e.onFallback&&e.onFallback(p))),p.averages=[]}p.frames=[]}}}),i.createElement(s.Provider,{value:p},m)}var c=n(53326),a=n(73321),f=n(37206),d=n(84917),v=n(69730),h=n.n(v),m=n(14906);let p=m.A?.theme?.extend?.colors;var y=n(29625);let b=(0,n(31387).b)({iTime:.5,iResolution:new y.Vector2(1,1)},`
    varying vec2 vUv;

    void main() {
      vUv = uv;
      gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
  `,`    

    uniform vec2 iResolution;
    uniform float iTime;

    varying vec2 vUv;

    
    float hash(vec2 p) {
      vec3 p3 = fract(vec3(p.xyx) * 0.13); 
      p3 += dot(p3, p3.yzx + 3.33); 
      return fract((p3.x + p3.y) * p3.z); 
    }
      
    float noise(in vec2 st) {
      vec2 i = floor(st);
      vec2 f = fract(st);
      // Four corners in 2D of a tile
      float a = hash(i);
      float b = hash(i + vec2(1.0, 0.0));
      float c = hash(i + vec2(0.0, 1.0));
      float d = hash(i + vec2(1.0, 1.0));
      // Smooth Interpolation
      // Cubic Hermine Curve.  Same as SmoothStep()
      vec2 u = f*f*(3.0-2.0*f);
      // u = smoothstep(0.,1.,f);
      // Mix 4 coorners percentages
      return mix(a, b, u.x) +
              (c - a)* u.y * (1.0 - u.x) +
              (d - b) * u.x * u.y;
    }
      
    // float saturate(float x) { 
    //   return clamp(x, 0.0, 0.4);
    // }

    void main() {
      
      vec3 diffuse = vec3(0.0, 0.0, 0.0);
      // vec2 uv = vUv*iResolution.xy;
      // vec2 uv = vUv;
      vec2 uv = (vUv.xy * 2.0 - iResolution.xy);  
      float speed = iTime * 0.3;
      
      // diffuse.rgb = vec3(
      //   smoothstep(
      //     1.0,
      //     0.1,
      //     abs(saturate(abs(
      //         noise(uv.xy*0.5) - noise(uv.xy*0.5 + vec2(speed*1.2 + uv.x*0.2 + uv.y*0.5, speed + uv.x * 0.2 - uv.y*0.5))
      //     )) -1.0)
     
      //   )
      // );

      diffuse.rgb = vec3(
        smoothstep(
          0.9, 
          0.2, 
          abs(saturate(abs(
              noise(uv.xy * 0.5) - noise(uv.xy * 0.5 + vec2(speed * 1.2 + uv.x * 0.1 + uv.y * 0.3, speed + uv.x * 0.1 - uv.y * 0.3))
          )) - 1.0)
        )
      );

      vec3 fadeColor = vec3(0.0,0.0,0.0);
      vec3 finalColor = mix(diffuse, fadeColor, 0.5);

      gl_FragColor = vec4(finalColor, 1.0);
    }
  `);(0,l.e)({TypologyNoiseMaterial:b});let g=({hasLoaded:e,inView:t})=>{let n=(0,i.useRef)(null),{viewport:o}=(0,l.D)();return(0,i.useEffect)(()=>{e(!0)},[]),(0,l.F)(({clock:e},r)=>{if(n.current&&t){let t=n.current,r=e.getElapsedTime();t&&(t.uniforms.iTime.value=r)}}),(0,r.jsx)(r.Fragment,{children:(0,i.useMemo)(()=>(0,r.jsxs)("mesh",{children:[(0,r.jsx)("planeGeometry",{args:[o.width,o.height]}),(0,r.jsx)("typologyNoiseMaterial",{ref:n,iResoultion:new y.Vector2(o.width,o.height)})]}),[o])})},w=(0,f.default)(()=>Promise.all([n.e(8683),n.e(5105),n.e(2335)]).then(n.bind(n,67329)).then(e=>e.Perf),{loadableGenerated:{webpack:()=>[null]},ssr:!1}),x=({typos:e,inView:t=!1})=>{let n,l,s=(0,i.useRef)(null),[f,v]=(0,i.useState)([]),[m,y]=(0,i.useState)(!1),[b,x]=(0,i.useState)(1),E=(0,a.useSearchParams)().get("dev"),{resolved:C,canRunWebGL:S,maxDpr:j,reducedMotion:z}=(0,d.A)();return((0,i.useEffect)(()=>{let t=s.current;if(e&&v(e),t&&!e){let e=t?.parentNode?.parentNode;if(e){let t=[...e.classList].filter(e=>e?.includes("typology"));t.length>0&&v(t[0].split("-").slice(1))}}},[s?.current]),C&&S&&!z)?(0,r.jsxs)(c.az,{ref:s,...{className:"typology-wrapper",initial:"inactive",animate:m&&f.length>0?"active":"inactive",variants:{inactive:{opacity:0},active:{opacity:1,transition:{duration:2}}}},children:[(0,r.jsx)(c.az,{...(n=f,f.includes("workspaceConsultancy")&&(n=["offices","tallBuildings"]),f.includes("exhibitions")&&(n=["education","culture"]),f.includes("products")&&(n=["retail","residential"]),f.includes("installationsPavilions")&&(n=["culture","hospitality"]),f.includes("masterplans")&&(n=["transportationInfrastructure","civic"]),f.includes("virtualSpaces")&&(n=["mixedUse","hospitality"]),f.includes("interiorArchitecture")&&(n=["offices","residential"]),l=n.map(e=>p&&p[e]),{className:h()("typology-gradient",{show:t}),style:{background:l.length<2?l.join(","):`linear-gradient(to right, ${l.join(",")} )`}})}),(0,r.jsx)(c.az,{...{className:h()("typology-mask",{show:t})},children:(0,r.jsxs)(o.Hl,{dpr:b,frameloop:t?"always":"demand",children:[(0,r.jsx)(i.Suspense,{fallback:null,children:(0,r.jsx)(g,{hasLoaded:()=>{y(!0)},inView:t})}),E&&(0,r.jsx)(w,{position:"bottom-left",style:{zIndex:1e3}}),(0,r.jsx)(u,{onIncline:()=>x(j),onDecline:()=>x(1)})]})})]}):null}},88745:(e,t,n)=>{e.exports=n(77930)},94400:(e,t,n)=>{n.d(t,{Af:()=>c,Go:()=>h,Nz:()=>l,u5:()=>a,y3:()=>v});var r,i,o=n(12115);function l(e,t,n){if(!e)return;if(!0===n(e))return e;let r=t?e.return:e.child;for(;r;){let e=l(r,t,n);if(e)return e;r=t?null:r.sibling}}function s(e){try{return Object.defineProperties(e,{_currentRenderer:{get:()=>null,set(){}},_currentRenderer2:{get:()=>null,set(){}}})}catch(t){return e}}"u">typeof window&&((null==(r=window.document)?void 0:r.createElement)||(null==(i=window.navigator)?void 0:i.product)==="ReactNative")?o.useLayoutEffect:o.useEffect;let u=s(o.createContext(null));class c extends o.Component{render(){return o.createElement(u.Provider,{value:this._reactInternals},this.props.children)}}function a(){let e=o.useContext(u);if(null===e)throw Error("its-fine: useFiber must be called within a <FiberProvider />!");let t=o.useId();return o.useMemo(()=>{for(let n of[e,null==e?void 0:e.alternate]){if(!n)continue;let e=l(n,!1,e=>{let n=e.memoizedState;for(;n;){if(n.memoizedState===t)return!0;n=n.next}});if(e)return e}},[e,t])}let f=Symbol.for("react.context"),d=e=>null!==e&&"object"==typeof e&&"$$typeof"in e&&e.$$typeof===f;function v(){let e=function(){let e=a(),[t]=o.useState(()=>new Map);t.clear();let n=e;for(;n;){let e=n.type;d(e)&&e!==u&&!t.has(e)&&t.set(e,o.use(s(e))),n=n.return}return t}();return o.useMemo(()=>Array.from(e.keys()).reduce((t,n)=>r=>o.createElement(t,null,o.createElement(n.Provider,{...r,value:e.get(n)})),e=>o.createElement(c,{...e})),[e])}function h(){if(!o.Activity)throw Error("its-fine: useActivityBridge requires React 19.2 or later!");let e=a(),[t]=o.useState(()=>{let t,n=[],r=!1;l(e,!0,e=>{var t,i;if(e.elementType===o.Activity){let r=(null==(t=e.child)?void 0:t.tag)===22?e.child.stateNode:null;if("number"!=typeof(null==r?void 0:r._visibility))throw Error("its-fine: unsupported React Activity internals!");n.push(r)}else 22===e.tag&&(null==(i=e.return)?void 0:i.elementType)!==o.Activity&&(r=!0)});let i="hidden",s=new Set,u={mounted:!1,connected:!1,subscribe:e=>(s.add(e),()=>{s.delete(e)}),sync(e){u.mounted&&!u.connected&&r&&n.length>0?t||(t=function(e){if("function"==typeof requestAnimationFrame){let t=requestAnimationFrame(e);return()=>cancelAnimationFrame(t)}let t=setTimeout(e,16);return()=>clearTimeout(t)}(()=>{t=void 0,u.sync(!0)})):(null==t||t(),t=void 0);let o=i;if(u.mounted?u.connected?o="visible":e&&(o=n.every(e=>(1&e._visibility)!=0)?"visible":"hidden"):o="hidden",i!==o)for(let e of(i=o,s))e()},Bridge:({children:e})=>o.createElement(o.Activity,{mode:o.useSyncExternalStore(u.subscribe,()=>i,()=>"hidden")},e)};return u});return o.useInsertionEffect(()=>(t.mounted=!0,queueMicrotask(()=>t.sync(!1)),()=>{t.mounted=!1,queueMicrotask(()=>t.sync(!1))}),[t]),o.useLayoutEffect(()=>(t.connected=!0,t.sync(!1),()=>{t.connected=!1,t.sync(!0)}),[t]),t.Bridge}}}]);