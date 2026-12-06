import { useEffect, useRef, useState } from 'react';

/**
 * Reports whether the element enters or leaves the viewport, and returns the
 * cleanup that stops observing. Browsers without IntersectionObserver treat the
 * element as visible so the panel keeps working on older engines.
 */
export const observeElementVisibility = (node: Element, onChange: (visible: boolean) => void): (() => void) => {
    if (typeof IntersectionObserver === 'undefined') {
        onChange(true);

        return () => undefined;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => onChange(entry.isIntersecting));
    });

    observer.observe(node);

    return () => observer.disconnect();
};

/**
 * Tracks whether the returned ref is inside the viewport. The first value is
 * false until the observer reports the element, which keeps off-screen work
 * (such as resource polling) from starting during the initial render.
 */
export default function useElementVisibility<T extends Element>() {
    const ref = useRef<T | null>(null);
    const [visible, setVisible] = useState(false);

    useEffect(() => {
        const node = ref.current;

        if (!node) return;

        return observeElementVisibility(node, setVisible);
    }, []);

    return [ref, visible] as const;
}
