import React from 'react';

interface ErrorBoundaryState {
  hasError: boolean;
}

export class ErrorBoundary extends React.Component<
  { children: React.ReactNode },
  ErrorBoundaryState
> {
  constructor(props: { children: React.ReactNode }) {
    super(props);
    this.state = { hasError: false };
  }

  static getDerivedStateFromError(): ErrorBoundaryState {
    return { hasError: true };
  }

  componentDidCatch(error: Error): void {
    console.error('NeoLives Mart UI error boundary caught:', error);
  }

  render() {
    if (this.state.hasError) {
      return (
        <div className="min-h-screen bg-[#FAF8F0] flex items-center justify-center p-6">
          <div className="max-w-md w-full bg-white border border-[#E4DFD2] border-t-4 border-t-[#0C5138] rounded-xl p-8 text-center shadow-lg space-y-4">
            <h1 className="font-heading text-3xl font-semibold text-[#073B2B]">
              Something went wrong
            </h1>
            <p className="text-sm text-[#556157] leading-relaxed">
              Please reload the page to return to NeoLives Mart. Your cart and saved items remain safe in your browser.
            </p>
            <button
              type="button"
              onClick={() => window.location.reload()}
              className="px-6 py-2.5 rounded-lg bg-[#0C5138] hover:bg-[#073B2B] text-white text-sm font-semibold transition-colors"
            >
              Reload Storefront
            </button>
          </div>
        </div>
      );
    }
    return this.props.children;
  }
}
