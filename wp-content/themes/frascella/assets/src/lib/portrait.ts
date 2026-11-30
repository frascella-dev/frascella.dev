/**
 * The hero's portrait in WebGL (design: Portrait): the pointer's speed smears the photo
 * along its direction and splits red and blue («mosso»), a slight bulge follows the
 * pointer over the card, and at rest it breathes. The `<img>` underneath is the photo
 * itself: the canvas fades in over it only once its texture is loaded, so without WebGL,
 * or before, the page shows the plain picture. Under reduced motion it does not breathe.
 */
import { everyFrame, pointer, reducedMotion } from "./pointer.ts";

const VERTEX = "attribute vec2 p;varying vec2 v;void main(){v=p*0.5+0.5;v.y=1.0-v.y;gl_Position=vec4(p,0.0,1.0);}";
// 14 taps along the velocity, the channels offset ×1.35 / ×1 / ×0.65; bulge radius 0.45;
// idle smear 0.010·sin(t).
const FRAGMENT =
    "precision mediump float;varying vec2 v;uniform sampler2D t;uniform vec2 m;uniform vec2 vel;uniform float h;uniform float time;" +
    "void main(){vec2 uv=v;vec2 d=uv-m;float k=smoothstep(0.45,0.0,length(d))*h;uv-=d*k*0.16;" +
    "vec2 dir=vel+vec2(0.010*sin(time*0.0007),0.0);vec3 c=vec3(0.0);float tw=0.0;" +
    "for(int i=0;i<14;i++){float s=float(i)/13.0-0.5;float w=1.0-abs(s)*1.6;vec2 o=dir*s;" +
    "c.r+=texture2D(t,uv+o*1.35).r*w;c.g+=texture2D(t,uv+o).g*w;c.b+=texture2D(t,uv+o*0.65).b*w;tw+=w;}" +
    "gl_FragColor=vec4(c/tw,1.0);}";

export function initPortrait(root: ParentNode = document): void {
    for (const host of root.querySelectorAll<HTMLElement>(".fd-portrait")) {
        const canvas = host.querySelector<HTMLCanvasElement>("canvas[data-src]");
        if (!canvas || canvas.dataset.bound === "true") continue;
        canvas.dataset.bound = "true";
        start(host, canvas);
    }
}

function context(cv: HTMLCanvasElement): WebGLRenderingContext | null {
    try {
        // preserveDrawingBuffer: a screenshot or an export shows the frame, not a blank.
        return cv.getContext("webgl", { premultipliedAlpha: false, preserveDrawingBuffer: true, antialias: false });
    } catch {
        return null;
    }
}

function start(host: HTMLElement, cv: HTMLCanvasElement): void {
    const gl = context(cv);
    if (!gl) return;
    const shader = (type: number, src: string) => {
        const s = gl.createShader(type);
        if (!s) return null;
        gl.shaderSource(s, src);
        gl.compileShader(s);
        return gl.getShaderParameter(s, gl.COMPILE_STATUS) ? s : null;
    };
    const vs = shader(gl.VERTEX_SHADER, VERTEX);
    const fs = shader(gl.FRAGMENT_SHADER, FRAGMENT);
    const pr = gl.createProgram();
    if (!vs || !fs || !pr) return;
    gl.attachShader(pr, vs);
    gl.attachShader(pr, fs);
    gl.linkProgram(pr);
    if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return;
    gl.useProgram(pr);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]), gl.STATIC_DRAW);
    const loc = gl.getAttribLocation(pr, "p");
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
    const tex = gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D, tex);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    const u = {
        m: gl.getUniformLocation(pr, "m"),
        vel: gl.getUniformLocation(pr, "vel"),
        h: gl.getUniformLocation(pr, "h"),
        time: gl.getUniformLocation(pr, "time"),
    };

    const reduce = reducedMotion();
    const vel = { x: 0, y: 0 };
    const mu = { x: 0.5, y: 0.5 };
    let h = 0;
    let prev: { x: number; y: number } | null = null;
    let ready = false;

    const img = new Image();
    img.onload = () => {
        try {
            gl.bindTexture(gl.TEXTURE_2D, tex);
            gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, img);
            ready = true;
            cv.setAttribute("data-ready", "true");
        } catch {
            // A picture the browser will not hand to WebGL: the <img> stays.
        }
    };
    img.src = cv.dataset.src ?? "";

    everyFrame((t) => {
        if (!host.isConnected) return false;
        if (!ready) return;
        const rc = host.getBoundingClientRect();
        if (rc.bottom < 0 || rc.top > window.innerHeight) return;
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const W = Math.round(rc.width * dpr);
        const H = Math.round(rc.height * dpr);
        if (cv.width !== W || cv.height !== H) {
            cv.width = W;
            cv.height = H;
        }
        const m = pointer;
        const inside = m.has && m.x > rc.left && m.x < rc.right && m.y > rc.top && m.y < rc.bottom;
        let tvx = 0;
        let tvy = 0;
        if (m.has && prev) {
            tvx = ((m.x - prev.x) / rc.width) * 2.2;
            tvy = ((m.y - prev.y) / rc.height) * 2.2;
            const near = inside ? 1 : 0.35;
            tvx *= near;
            tvy *= near;
        }
        if (m.has) prev = { x: m.x, y: m.y };
        const clamp = (v: number) => Math.max(-0.14, Math.min(0.14, v));
        vel.x += (clamp(tvx) - vel.x) * 0.16;
        vel.y += (clamp(tvy) - vel.y) * 0.16;
        h += ((inside ? 1 : 0) - h) * 0.08;
        if (inside) {
            mu.x += ((m.x - rc.left) / rc.width - mu.x) * 0.2;
            mu.y += ((m.y - rc.top) / rc.height - mu.y) * 0.2;
        }
        gl.viewport(0, 0, W, H);
        gl.uniform2f(u.m, mu.x, mu.y);
        gl.uniform2f(u.vel, vel.x, vel.y);
        gl.uniform1f(u.h, h);
        gl.uniform1f(u.time, reduce ? 0 : t);
        gl.drawArrays(gl.TRIANGLES, 0, 6);
    });
}
