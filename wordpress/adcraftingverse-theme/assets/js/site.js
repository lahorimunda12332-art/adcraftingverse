(function(){
 const toggle=document.querySelector('.acv-menu-toggle');
 const nav=document.querySelector('#acv-navigation');
 if(toggle&&nav){toggle.addEventListener('click',function(){const open=nav.classList.toggle('is-open');toggle.setAttribute('aria-expanded',String(open));document.body.classList.toggle('acv-menu-open',open);});nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('is-open');toggle.setAttribute('aria-expanded','false');document.body.classList.remove('acv-menu-open');}));}
 const reveal=document.querySelectorAll('.acv-reveal');
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('is-visible');observer.unobserve(entry.target);}}),{threshold:.12});reveal.forEach(el=>observer.observe(el));}else{reveal.forEach(el=>el.classList.add('is-visible'));}
 const canvas=document.querySelector('.acv-three-canvas');
 if(!canvas||!window.THREE||window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 let renderer,scene,camera,group,frame;
 try{
  renderer=new THREE.WebGLRenderer({canvas,alpha:true,antialias:true});
  renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,1.7));
  renderer.setSize(canvas.clientWidth,canvas.clientHeight,false);
  scene=new THREE.Scene();
  camera=new THREE.PerspectiveCamera(42,canvas.clientWidth/canvas.clientHeight,.1,100);
  camera.position.z=7;
  group=new THREE.Group();scene.add(group);
  const knot=new THREE.TorusKnotGeometry(1.25,.34,150,18,2,3);
  const material=new THREE.MeshStandardMaterial({color:0xc6ff4d,metalness:.65,roughness:.24,wireframe:true});
  const mesh=new THREE.Mesh(knot,material);group.add(mesh);
  const core=new THREE.Mesh(new THREE.IcosahedronGeometry(.72,2),new THREE.MeshStandardMaterial({color:0x9b7bff,metalness:.35,roughness:.2,transparent:true,opacity:.72,wireframe:false}));group.add(core);
  const pointsGeometry=new THREE.BufferGeometry();const count=window.innerWidth<700?450:900;const positions=new Float32Array(count*3);
  for(let i=0;i<count*3;i++)positions[i]=(Math.random()-.5)*12;
  pointsGeometry.setAttribute('position',new THREE.BufferAttribute(positions,3));
  const points=new THREE.Points(pointsGeometry,new THREE.PointsMaterial({color:0xb9c6d8,size:.018,transparent:true,opacity:.55}));scene.add(points);
  scene.add(new THREE.AmbientLight(0xffffff,.65));const light=new THREE.PointLight(0xc6ff4d,2.2,20);light.position.set(3,3,5);scene.add(light);
  const resize=()=>{const w=canvas.clientWidth,h=canvas.clientHeight;if(!w||!h)return;renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();};
  window.addEventListener('resize',resize,{passive:true});
  const start=performance.now();
  const animate=now=>{frame=requestAnimationFrame(animate);const t=(now-start)*.00035;group.rotation.x=Math.sin(t)*.22;group.rotation.y=t;mesh.rotation.z=t*.5;points.rotation.y=-t*.25;renderer.render(scene,camera);};
  frame=requestAnimationFrame(animate);
  window.addEventListener('pagehide',()=>{cancelAnimationFrame(frame);renderer.dispose();knot.dispose();material.dispose();pointsGeometry.dispose();},{once:true});
 }catch(e){canvas.style.display='none';}
})();