import { observeElementVisibility } from '@/lib/useElementVisibility';

type ObserverCallback = (entries: Array<{ isIntersecting: boolean }>) => void;

class MockIntersectionObserver {
    static last: MockIntersectionObserver;

    public callback: ObserverCallback;
    public disconnect = jest.fn();
    public observe = jest.fn();
    public unobserve = jest.fn();

    constructor(callback: ObserverCallback) {
        this.callback = callback;
        MockIntersectionObserver.last = this;
    }

    public emit(isIntersecting: boolean) {
        this.callback([{ isIntersecting }]);
    }
}

const node = {} as Element;

describe('@/lib/useElementVisibility.ts', () => {
    afterEach(() => {
        delete (globalThis as any).IntersectionObserver;
    });

    it('reports the element scrolling into and out of view, and disconnects on cleanup', () => {
        (globalThis as any).IntersectionObserver = MockIntersectionObserver;
        const onChange = jest.fn();

        const stop = observeElementVisibility(node, onChange);

        expect(MockIntersectionObserver.last.observe).toHaveBeenCalledWith(node);
        expect(onChange).not.toHaveBeenCalled();

        MockIntersectionObserver.last.emit(true);
        expect(onChange).toHaveBeenLastCalledWith(true);

        MockIntersectionObserver.last.emit(false);
        expect(onChange).toHaveBeenLastCalledWith(false);

        stop();
        expect(MockIntersectionObserver.last.disconnect).toHaveBeenCalled();
    });

    it('treats the element as visible when IntersectionObserver is unavailable', () => {
        delete (globalThis as any).IntersectionObserver;
        const onChange = jest.fn();

        const stop = observeElementVisibility(node, onChange);

        expect(onChange).toHaveBeenCalledWith(true);

        stop();
    });
});
