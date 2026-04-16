import * as THREE from 'three';
import { FBXLoader } from 'three/addons/loaders/FBXLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { CSS2DRenderer, CSS2DObject } from 'three/addons/renderers/CSS2DRenderer.js';

const container = document.getElementById('illustration-3d-container');
const width = container.clientWidth;
const height = container.clientHeight;

const scene = new THREE.Scene();
scene.background = new THREE.Color(0x000000);

const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 10000);

scene.add(new THREE.AmbientLight(0xffffff, 0.6));

const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
dirLight.position.set(100, 200, 50);
dirLight.castShadow = true;
scene.add(dirLight);

const fillLight = new THREE.DirectionalLight(0xffffff, 0.3);
fillLight.position.set(-100, -50, -50);
scene.add(fillLight);

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setSize(width, height);
renderer.setPixelRatio(window.devicePixelRatio);
renderer.shadowMap.enabled = true;
container.appendChild(renderer.domElement);

const labelRenderer = new CSS2DRenderer();
labelRenderer.setSize(width, height);
labelRenderer.domElement.style.position = 'absolute';
labelRenderer.domElement.style.top = '0px';
labelRenderer.domElement.style.pointerEvents = 'none';
container.appendChild(labelRenderer.domElement);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.dampingFactor = 0.05;

scene.add(new THREE.AxesHelper(5000));

const insetWidth = 150;
const insetHeight = 150;
const insetRenderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
insetRenderer.setSize(insetWidth, insetHeight);
insetRenderer.setPixelRatio(window.devicePixelRatio);
insetRenderer.setClearColor(0x000000, 0);
insetRenderer.domElement.style.position = 'absolute';
insetRenderer.domElement.style.top = '10px';
insetRenderer.domElement.style.left = '10px';
insetRenderer.domElement.style.borderRadius = '8px';
insetRenderer.domElement.style.border = '1px solid rgba(255,255,255,0.2)';
insetRenderer.domElement.style.background = 'rgba(0,0,0,0.6)';
insetRenderer.domElement.style.pointerEvents = 'none';
container.appendChild(insetRenderer.domElement);

const insetScene = new THREE.Scene();
const insetCamera = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
insetCamera.position.set(3, 2, 3);
insetCamera.lookAt(0, 0, 0);
insetScene.add(new THREE.AxesHelper(1.5));

const axisLabels = [
    { text: 'X', color: '#ff4444', pos: [1.7, 0, 0] },
    { text: 'Y', color: '#44ff44', pos: [0, 1.7, 0] },
    { text: 'Z', color: '#4444ff', pos: [0, 0, 1.7] }
];
axisLabels.forEach(({ text, color, pos }) => {
    const div = document.createElement('div');
    div.textContent = text;
    div.style.color = color;
    div.style.fontSize = '14px';
    div.style.fontWeight = 'bold';
    div.style.fontFamily = 'monospace';
    const label = new CSS2DObject(div);
    label.position.set(...pos);
    insetScene.add(label);
});

const insetLabelRenderer = new CSS2DRenderer();
insetLabelRenderer.setSize(insetWidth, insetHeight);
insetLabelRenderer.domElement.style.position = 'absolute';
insetLabelRenderer.domElement.style.top = '10px';
insetLabelRenderer.domElement.style.left = '10px';
insetLabelRenderer.domElement.style.pointerEvents = 'none';
container.appendChild(insetLabelRenderer.domElement);

function createDimensionLine(p1, p2, offset, labelText) {
    const group = new THREE.Group();
    const p1Off = p1.clone().add(offset);
    const p2Off = p2.clone().add(offset);

    const lineMat = new THREE.LineBasicMaterial({ color: 0xffffff });
    group.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints([p1Off, p2Off]), lineMat));

    const dotGeo = new THREE.SphereGeometry(0.015, 8, 8);
    const dotMat = new THREE.MeshBasicMaterial({ color: 0xffffff });

    const dot1 = new THREE.Mesh(dotGeo, dotMat);
    dot1.position.copy(p1Off);
    group.add(dot1);

    const dot2 = new THREE.Mesh(dotGeo, dotMat);
    dot2.position.copy(p2Off);
    group.add(dot2);

    const connMat = new THREE.LineBasicMaterial({ color: 0x888888 });
    group.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints([p1, p1Off]), connMat));
    group.add(new THREE.Line(new THREE.BufferGeometry().setFromPoints([p2, p2Off]), connMat));

    const div = document.createElement('div');
    div.className = 'dimension-label';
    div.textContent = labelText;
    const label = new CSS2DObject(div);
    label.position.copy(p1Off.clone().lerp(p2Off, 0.5));
    group.add(label);

    return group;
}

const loader = new FBXLoader();
loader.load('model/wood/wood.fbx', (object) => {
    let woodMaterial = null;
    object.traverse((child) => {
        if (child.isMesh && child.material && !woodMaterial) {
            woodMaterial = Array.isArray(child.material) ? child.material[0] : child.material;
        }
    });

    if (!woodMaterial) {
        woodMaterial = new THREE.MeshStandardMaterial({ color: 0x8b5a2b });
    }

    if (woodMaterial.map) {
        woodMaterial.map.wrapS = THREE.RepeatWrapping;
        woodMaterial.map.wrapT = THREE.RepeatWrapping;
    }

    const assembly = new THREE.Group();

    const plank1 = new THREE.Mesh(new THREE.BoxGeometry(3.0, 0.2, 0.5), woodMaterial);
    plank1.position.set(1.5, 0.1, -0.25);
    assembly.add(plank1);

    const plank2 = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.2, 0.5), woodMaterial);
    plank2.position.set(1.54, 0.1, -0.75);
    assembly.add(plank2);

    const plank3 = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.2, 0.4), woodMaterial);
    plank3.position.set(1.56, 0.3, -0.5);
    assembly.add(plank3);

    scene.add(assembly);

    const box = new THREE.Box3().setFromObject(assembly);
    const center = box.getCenter(new THREE.Vector3());
    const v = (x, y, z) => new THREE.Vector3(x, y, z);

    scene.add(createDimensionLine(v(0, 0.2, 0), v(3.0, 0.2, 0), new THREE.Vector3(0, 0.15, 0.15), '3m'));
    scene.add(createDimensionLine(v(3.0, 0, 0), v(3.0, 0.2, 0), new THREE.Vector3(0.15, 0, 0.15), '0.2m'));
    scene.add(createDimensionLine(v(0, 0, -0.5), v(0.54, 0, -0.5), new THREE.Vector3(0, -0.15, -0.15), '0.54m'));
    scene.add(createDimensionLine(v(2.54, 0, -0.5), v(3.0, 0, -0.5), new THREE.Vector3(0, -0.15, -0.15), '0.46m'));
    scene.add(createDimensionLine(v(0.54, 0, -1.0), v(2.54, 0, -1.0), new THREE.Vector3(0, 0, -0.2), '2m'));
    scene.add(createDimensionLine(v(0.54, 0, -0.5), v(0.54, 0, -1.0), new THREE.Vector3(-0.2, 0, 0), '0.5m'));
    scene.add(createDimensionLine(v(0.54, 0, -1.0), v(0.54, 0.2, -1.0), new THREE.Vector3(-0.15, 0, -0.15), '0.2m'));
    scene.add(createDimensionLine(v(0.56, 0.4, -0.3), v(0.56, 0.4, -0.7), new THREE.Vector3(-0.15, 0.1, 0), '0.4m'));
    scene.add(createDimensionLine(v(0.54, 0.2, -0.5), v(0.56, 0.2, -0.5), new THREE.Vector3(0, 0.1, 0.15), '0.02m'));
    scene.add(createDimensionLine(v(3.0, 0, 0), v(3.0, 0, -0.5), new THREE.Vector3(0.2, 0, 0), '0.5m'));

    const size = box.getSize(new THREE.Vector3());
    const maxDim = Math.max(size.x, size.y, size.z);
    const fov = camera.fov * (Math.PI / 180);
    let dist = Math.abs((maxDim / 2) / Math.tan(fov / 2)) * 1.3;

    camera.position.set(center.x - dist * 0.7, center.y + dist * 0.9, center.z + dist * 0.9);
    camera.lookAt(center);
    controls.target.copy(center);
    controls.update();
}, () => { }, (error) => {
    console.error(error);
});

window.addEventListener('resize', () => {
    const w = container.clientWidth;
    const h = container.clientHeight;
    if (w > 0 && h > 0) {
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
        labelRenderer.setSize(w, h);
    }
});

renderer.setAnimationLoop(() => {
    controls.update();

    insetCamera.position.copy(camera.position).sub(controls.target).normalize().multiplyScalar(4);
    insetCamera.lookAt(0, 0, 0);

    renderer.render(scene, camera);
    labelRenderer.render(scene, camera);
    insetRenderer.render(insetScene, insetCamera);
    insetLabelRenderer.render(insetScene, insetCamera);
});