import { useEffect, useRef } from "react";
import * as THREE from "three";

export default function ThreeBackdrop() {
  const host = useRef(null);

  useEffect(() => {
    const element = host.current;
    if (!element) return;
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    let renderer;
    let frame = 0;
    let observer;
    let active = !document.hidden;
    let disposed = false;

    try {
      const scene = new THREE.Scene();
      const camera = new THREE.PerspectiveCamera(48, 1, 0.1, 100);
      camera.position.z = 8;
      renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
      renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
      renderer.setSize(element.clientWidth || 420, element.clientHeight || 420);
      renderer.setClearColor(0x000000, 0);
      element.appendChild(renderer.domElement);

      const group = new THREE.Group();
      scene.add(group);
      const geometry = new THREE.TorusKnotGeometry(1.55, 0.012, 180, 8, 2, 3);
      const material = new THREE.MeshBasicMaterial({ color: 0xb7f36b, transparent: true, opacity: 0.7 });
      const knot = new THREE.Mesh(geometry, material);
      group.add(knot);

      const points = new THREE.BufferGeometry();
      const positions = new Float32Array(420 * 3);
      for (let i = 0; i < 420; i++) {
        const radius = 2.2 + Math.random() * 1.6;
        const angle = Math.random() * Math.PI * 2;
        positions[i * 3] = Math.cos(angle) * radius;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 4.4;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 2.2;
      }
      points.setAttribute("position", new THREE.BufferAttribute(positions, 3));
      const particles = new THREE.Points(points, new THREE.PointsMaterial({ color: 0xa78bfa, size: 0.022, transparent: true, opacity: 0.75 }));
      group.add(particles);

      const resize = () => {
        const width = Math.max(element.clientWidth, 1);
        const height = Math.max(element.clientHeight, 1);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
      };
      const draw = () => {
        if (disposed || !active) return;
        if (!reduced) {
          group.rotation.y += 0.0018;
          group.rotation.x += 0.0007;
          knot.rotation.z += 0.001;
        }
        renderer.render(scene, camera);
        if (!reduced) frame = requestAnimationFrame(draw);
      };
      observer = new ResizeObserver(resize);
      observer.observe(element);
      const visibility = () => {
        active = !document.hidden;
        if (active && !reduced && !frame) draw();
        if (!active && frame) { cancelAnimationFrame(frame); frame = 0; }
      };
      document.addEventListener("visibilitychange", visibility);
      draw();

      return () => {
        disposed = true;
        cancelAnimationFrame(frame);
        observer?.disconnect();
        document.removeEventListener("visibilitychange", visibility);
        geometry.dispose();
        material.dispose();
        points.dispose();
        particles.material.dispose();
        renderer.dispose();
        renderer.domElement.remove();
      };
    } catch {
      renderer?.dispose();
      element.classList.add("three-fallback");
    }
  }, []);

  return <div className="three-backdrop" ref={host} aria-hidden="true" />;
}
