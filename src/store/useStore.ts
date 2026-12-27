import { useCallback, useEffect, useState } from 'react';
import { CATEGORIES, DEFAULT_THEME_SETTINGS, INITIAL_PRODUCTS, VALID_COUPONS } from '../data/catalog';
import {
  fetchLiveWooCommerceBundle,
  getConfiguredGoogleReviewUrl,
  getConfiguredStoreUrl,
  setConfiguredGoogleReviewUrl,
  setConfiguredStoreUrl,
} from '../services/woocommerce';
import {
  AuditEntry,
  BatchRecord,
  CartItem,
  CategoryItem,
  ConsultationBooking,
  CustomerUser,
  GoogleReviewsPayload,
  Language,
  LiveStoreReview,
  Order,
  PrescriptionRecord,
  Product,
  StoreSyncStatus,
  ThemeSettings,
} from '../types';

// Bumped to v4 for the exclusive 21-product Neolives & Neolife catalog.
const STORAGE_KEY = 'neolives_mart_state_v4';

interface PersistedState {
  cart: CartItem[];
  wishlist: string[];
  orders: Order[];
  batches: BatchRecord[];
  prescriptions: PrescriptionRecord[];
  auditLogs: AuditEntry[];
  consultations: ConsultationBooking[];
  theme: ThemeSettings;
  language: Language;
  user: CustomerUser | null;
}

const DEFAULT_USER: CustomerUser | null = null;

function loadState(): PersistedState {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (raw) {
      const parsed = JSON.parse(raw) as Partial<PersistedState>;
      return {
        cart: parsed.cart ?? [],
        wishlist: parsed.wishlist ?? [],
        orders: parsed.orders ?? [],
        batches: parsed.batches ?? [],
        prescriptions: parsed.prescriptions ?? [],
        auditLogs: parsed.auditLogs ?? [],
        consultations: parsed.consultations ?? [],
        theme: { ...DEFAULT_THEME_SETTINGS, ...(parsed.theme ?? {}) },
        language: parsed.language ?? 'en',
        user: parsed.user ?? DEFAULT_USER,
      };
    }
  } catch {
    // ignore storage errors
  }
  return {
    cart: [],
    wishlist: [],
    orders: [],
    batches: [],
    prescriptions: [],
    auditLogs: [],
    consultations: [],
    theme: DEFAULT_THEME_SETTINGS,
    language: 'en',
    user: DEFAULT_USER,
  };
}

export function useNeoLifeStore() {
  const [state, setState] = useState<PersistedState>(() => loadState());
  const [storeUrl, setStoreUrlState] = useState<string>(() => getConfiguredStoreUrl());
  const [googleReviewUrl, setGoogleReviewUrlState] = useState<string>(() => getConfiguredGoogleReviewUrl());
  const [products, setProducts] = useState<Product[]>(INITIAL_PRODUCTS);
  const [categories, setCategories] = useState<CategoryItem[]>(CATEGORIES);
  const [storeReviews, setStoreReviews] = useState<LiveStoreReview[]>([]);
  const [googleReviews, setGoogleReviews] = useState<GoogleReviewsPayload>({
    configured: false,
    displayName: '',
    rating: 0,
    userRatingCount: 0,
    googleMapsUri: '',
    writeReviewUri: getConfiguredGoogleReviewUrl(),
    reviews: [],
  });
  const [syncStatus, setSyncStatus] = useState<StoreSyncStatus>('loading');
  const [syncError, setSyncError] = useState<string | null>(null);
  const [toast, setToast] = useState<string | null>(null);

  const syncLiveCatalog = useCallback(async (targetUrl?: string) => {
    const url = targetUrl ?? getConfiguredStoreUrl();
    setSyncStatus('loading');
    setSyncError(null);
    const result = await fetchLiveWooCommerceBundle(url);
    if (result.products.length > 0) {
      setProducts(result.products);
      setCategories(result.categories.length > 0 ? result.categories : CATEGORIES);
      setSyncStatus('live');
    } else {
      // Keep the exclusive 21-product Neolives & Neolife catalog visible while live Store API is empty or offline.
      setProducts(INITIAL_PRODUCTS);
      setCategories(CATEGORIES);
      if (result.error) {
        setSyncError(result.error);
        setSyncStatus('offline');
      } else {
        setSyncStatus('empty');
      }
    }
    setStoreReviews(result.storeReviews);
    setGoogleReviews(result.googleReviews);
  }, []);

  useEffect(() => {
    void syncLiveCatalog(storeUrl);
  }, [storeUrl, syncLiveCatalog]);

  const updateStoreConnection = useCallback(
    (nextStoreUrl: string, nextGoogleUrl: string) => {
      const cleanStore = setConfiguredStoreUrl(nextStoreUrl);
      setConfiguredGoogleReviewUrl(nextGoogleUrl);
      setStoreUrlState(cleanStore);
      setGoogleReviewUrlState(nextGoogleUrl.trim());
      setGoogleReviews((prev) => ({
        ...prev,
        writeReviewUri: nextGoogleUrl.trim() || prev.writeReviewUri,
      }));
      void syncLiveCatalog(cleanStore);
    },
    [syncLiveCatalog]
  );

  useEffect(() => {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch {
      // ignore quota errors
    }
  }, [state]);

  // Apply live Theme Control Center CSS tokens to :root
  useEffect(() => {
    const root = document.documentElement;
    root.style.setProperty('--nl-forest', state.theme.primaryColor);
    root.style.setProperty('--nl-deep', state.theme.deepColor);
    root.style.setProperty('--nl-herbal', state.theme.herbalColor);
    root.style.setProperty('--nl-ivory', state.theme.ivoryColor);
    root.style.setProperty('--nl-gold', state.theme.goldColor);
    root.style.setProperty('--nl-radius', `${state.theme.borderRadius}px`);
    root.style.setProperty('--nl-container', `${state.theme.containerWidth}px`);
  }, [state.theme]);

  const showToast = useCallback((msg: string) => {
    setToast(msg);
    window.setTimeout(() => {
      setToast((prev) => (prev === msg ? null : prev));
    }, 3000);
  }, []);

  const addToCart = useCallback(
    (productId: string, variantId: string, quantity = 1) => {
      const product = products.find((p) => p.id === productId);
      setState((prev) => {
        const idx = prev.cart.findIndex((i) => i.productId === productId && i.variantId === variantId);
        const nextCart = [...prev.cart];
        if (idx >= 0) {
          nextCart[idx] = { ...nextCart[idx], quantity: nextCart[idx].quantity + quantity };
        } else {
          nextCart.push({ productId, variantId, quantity });
        }
        return { ...prev, cart: nextCart };
      });
      if (product) showToast(`${product.name} added to bag`);
    },
    [products, showToast]
  );

  const updateCartQty = useCallback((productId: string, variantId: string, delta: number) => {
    setState((prev) => {
      const nextCart = prev.cart
        .map((i) =>
          i.productId === productId && i.variantId === variantId
            ? { ...i, quantity: i.quantity + delta }
            : i
        )
        .filter((i) => i.quantity > 0);
      return { ...prev, cart: nextCart };
    });
  }, []);

  const removeFromCart = useCallback((productId: string, variantId: string) => {
    setState((prev) => ({
      ...prev,
      cart: prev.cart.filter((i) => !(i.productId === productId && i.variantId === variantId)),
    }));
  }, []);

  const clearCart = useCallback(() => {
    setState((prev) => ({ ...prev, cart: [] }));
  }, []);

  const toggleWishlist = useCallback(
    (productId: string) => {
      setState((prev) => {
        const exists = prev.wishlist.includes(productId);
        const next = exists ? prev.wishlist.filter((id) => id !== productId) : [...prev.wishlist, productId];
        showToast(exists ? 'Removed from wishlist' : 'Saved to wishlist');
        return { ...prev, wishlist: next };
      });
    },
    [showToast]
  );

  const cartDetailed = state.cart
    .map((item) => {
      const product = products.find((p) => p.id === item.productId);
      const variant = product?.variants.find((v) => v.id === item.variantId);
      if (!product || !variant) return null;
      return { ...item, product, variant, lineTotal: variant.price * item.quantity };
    })
    .filter((x): x is NonNullable<typeof x> => x !== null);

  const cartCount = cartDetailed.reduce((sum, i) => sum + i.quantity, 0);
  const cartSubtotal = cartDetailed.reduce((sum, i) => sum + i.lineTotal, 0);
  const cartRequiresRx = cartDetailed.some((i) => i.product.requiresPrescription);

  const placeOrder = useCallback(
    (payload: {
      customerName: string;
      customerEmail: string;
      customerPhone: string;
      shippingAddress: string;
      pincode: string;
      paymentMethod: 'Razorpay' | 'PayU' | 'COD';
      couponCode?: string;
      prescriptionFile?: { name: string; type: string; notes: string };
    }): Order => {
      const orderId = `NL-${Math.floor(10500 + Math.random() * 8900)}`;
      const nowStr = new Date().toISOString().slice(0, 10);
      const timeStr = new Date().toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
      });

      const coupon = payload.couponCode ? VALID_COUPONS[payload.couponCode.toUpperCase()] : undefined;
      let discount = 0;
      if (coupon && cartSubtotal >= coupon.minCart) {
        discount = coupon.type === 'percent' ? Math.round((cartSubtotal * coupon.value) / 100) : coupon.value;
      }
      const shippingFee = cartSubtotal - discount >= 999 ? 0 : 75;
      const total = Math.max(0, cartSubtotal - discount + shippingFee);

      const rxId =
        cartRequiresRx && payload.prescriptionFile
          ? `RX-${new Date().getFullYear()}-${Math.floor(100 + Math.random() * 899)}`
          : undefined;

      const orderItems = cartDetailed.map((item) => {
        const eligibleBatch = state.batches
          .filter((b) => b.productId === item.productId && !b.recalled && b.quantity - b.allocated >= item.quantity)
          .sort((a, b) => a.expiryDate.localeCompare(b.expiryDate))[0];

        return {
          productId: item.productId,
          productName: item.product.name,
          variantLabel: item.variant.label,
          sku: item.variant.sku,
          unitPrice: item.variant.price,
          quantity: item.quantity,
          batchCode: eligibleBatch?.batchCode || 'WC-LIVE',
          requiresPrescription: item.product.requiresPrescription,
        };
      });

      const newOrder: Order = {
        id: orderId,
        date: nowStr,
        customerName: payload.customerName,
        customerEmail: payload.customerEmail,
        customerPhone: payload.customerPhone,
        shippingAddress: payload.shippingAddress,
        pincode: payload.pincode,
        paymentMethod: payload.paymentMethod,
        paymentMode: payload.paymentMethod === 'COD' ? 'COD Pending Collection' : 'Sandbox / Unconfigured',
        paymentStatus: payload.paymentMethod === 'COD' ? 'COD Scheduled' : 'Awaiting Gateway Verification',
        status: rxId ? 'Prescription Review' : 'Placed',
        subtotal: cartSubtotal,
        discount,
        shippingFee,
        total,
        couponCode: discount > 0 ? payload.couponCode?.toUpperCase() : undefined,
        items: orderItems,
        prescriptionId: rxId,
        courier: 'Shiprocket Integration Ready',
        timeline: [
          { label: 'Order Placed', time: timeStr, location: 'NeoLives Mart Online', completed: true },
          ...(rxId
            ? [{ label: 'Prescription Review', time: 'Pending reviewer', location: 'NeoLife Compliance Desk', completed: false }]
            : [{ label: 'Confirmed', time: 'Pending order desk', location: 'Udupi Fulfillment', completed: false }]),
          { label: 'Packed', time: rxId ? 'Locked until Rx approval' : 'Pending batch pick', location: 'Udupi Hub', completed: false },
          { label: 'Dispatched', time: 'Pending', location: 'Pending courier scan', completed: false },
        ],
      };

      setState((prev) => {
        const nextRx = [...prev.prescriptions];
        const nextAudit = [...prev.auditLogs];
        if (rxId && payload.prescriptionFile) {
          nextRx.unshift({
            id: rxId,
            orderId,
            customerName: payload.customerName,
            fileName: payload.prescriptionFile.name,
            fileType: payload.prescriptionFile.type || 'application/octet-stream',
            uploadedAt: timeStr,
            notes: payload.prescriptionFile.notes || 'Uploaded at checkout.',
            status: 'Pending',
            products: orderItems
              .filter((i) => i.requiresPrescription)
              .map((i) => `${i.productName} (${i.variantLabel})`),
          });
          nextAudit.unshift({
            id: `aud-${Date.now()}`,
            timestamp: timeStr,
            actor: 'Compliance Guard',
            module: 'Compliance',
            action: 'Prescription Queued',
            detail: `Order ${orderId} held for prescription review (${rxId}).`,
          });
        } else {
          nextAudit.unshift({
            id: `aud-${Date.now()}`,
            timestamp: timeStr,
            actor: 'Order Desk',
            module: 'Order',
            action: 'Order Placed',
            detail: `Order ${orderId} (${payload.paymentMethod}) recorded — INR ${total}.`,
          });
        }
        return {
          ...prev,
          cart: [],
          orders: [newOrder, ...prev.orders],
          prescriptions: nextRx,
          auditLogs: nextAudit,
        };
      });

      showToast(`Order ${orderId} created`);
      return newOrder;
    },
    [cartDetailed, cartRequiresRx, cartSubtotal, showToast, state.batches]
  );

  const reviewPrescription = useCallback(
    (rxId: string, decision: 'Approved' | 'Rejected', note: string) => {
      const timeStr = new Date().toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
      });
      setState((prev) => {
        const target = prev.prescriptions.find((p) => p.id === rxId);
        if (!target) return prev;
        const nextRx = prev.prescriptions.map((p) =>
          p.id === rxId ? { ...p, status: decision, reviewerNote: note, reviewedAt: timeStr } : p
        );
        const nextOrders = prev.orders.map((o) => {
          if (o.id !== target.orderId) return o;
          return {
            ...o,
            status: (decision === 'Approved' ? 'Confirmed' : 'On Hold (Rx Rejected)') as Order['status'],
            timeline: o.timeline.map((step) =>
              step.label === 'Prescription Review'
                ? { ...step, completed: decision === 'Approved', time: `${decision} · ${timeStr}` }
                : step
            ),
          };
        });
        const nextAudit: AuditEntry[] = [
          {
            id: `aud-${Date.now()}`,
            timestamp: timeStr,
            actor: 'Compliance Reviewer',
            module: 'Compliance',
            action: `Rx ${decision}`,
            detail: `${rxId} for Order ${target.orderId}: ${note || 'No additional notes.'}`,
          },
          ...prev.auditLogs,
        ];
        return { ...prev, prescriptions: nextRx, orders: nextOrders, auditLogs: nextAudit };
      });
      showToast(`Prescription ${rxId} marked ${decision}`);
    },
    [showToast]
  );

  const toggleBatchRecall = useCallback(
    (batchId: string) => {
      const timeStr = new Date().toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
      });
      setState((prev) => {
        const target = prev.batches.find((b) => b.id === batchId);
        if (!target) return prev;
        const nextRecalled = !target.recalled;
        return {
          ...prev,
          batches: prev.batches.map((b) => (b.id === batchId ? { ...b, recalled: nextRecalled } : b)),
          auditLogs: [
            {
              id: `aud-${Date.now()}`,
              timestamp: timeStr,
              actor: 'Inventory Admin',
              module: 'Batch',
              action: nextRecalled ? 'Batch Recalled' : 'Batch Restored',
              detail: `${target.batchCode} (${target.productName}) ${nextRecalled ? 'locked from FEFO dispatch' : 'returned to active pool'}.`,
            },
            ...prev.auditLogs,
          ],
        };
      });
      showToast('Batch status updated');
    },
    [showToast]
  );

  const addBatch = useCallback(
    (record: Omit<BatchRecord, 'id' | 'allocated' | 'recalled'>) => {
      const timeStr = new Date().toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
      });
      setState((prev) => ({
        ...prev,
        batches: [
          {
            ...record,
            id: `b-${Date.now()}`,
            allocated: 0,
            recalled: false,
          },
          ...prev.batches,
        ],
        auditLogs: [
          {
            id: `aud-${Date.now()}`,
            timestamp: timeStr,
            actor: 'Inventory Admin',
            module: 'Batch',
            action: 'New Batch Added',
            detail: `${record.batchCode} (${record.quantity} units, exp ${record.expiryDate}).`,
          },
          ...prev.auditLogs,
        ],
      }));
      showToast(`Batch ${record.batchCode} added`);
    },
    [showToast]
  );

  const updateTheme = useCallback((partial: Partial<ThemeSettings>) => {
    setState((prev) => ({ ...prev, theme: { ...prev.theme, ...partial } }));
  }, []);

  const resetTheme = useCallback(() => {
    setState((prev) => ({ ...prev, theme: DEFAULT_THEME_SETTINGS }));
    showToast('Theme reset to NeoLife defaults');
  }, [showToast]);

  const setLanguage = useCallback((language: Language) => {
    setState((prev) => ({ ...prev, language }));
  }, []);

  const loginCustomer = useCallback(
    (name: string, email: string, phone: string) => {
      setState((prev) => ({
        ...prev,
        user: {
          id: `usr-${Date.now()}`,
          name,
          email,
          phone,
          addresses: prev.user?.addresses ?? [],
        },
      }));
      showToast(`Welcome, ${name}`);
    },
    [showToast]
  );

  const logoutCustomer = useCallback(() => {
    setState((prev) => ({ ...prev, user: null }));
    showToast('Signed out');
  }, [showToast]);

  const addConsultation = useCallback(
    (booking: Omit<ConsultationBooking, 'id' | 'createdAt'>) => {
      const id = `CON-${Math.floor(1000 + Math.random() * 8999)}`;
      setState((prev) => ({
        ...prev,
        consultations: [
          {
            ...booking,
            id,
            createdAt: new Date().toLocaleDateString('en-IN'),
          },
          ...prev.consultations,
        ],
      }));
      showToast(`Consultation request ${id} received`);
      return id;
    },
    [showToast]
  );

  return {
    storeUrl,
    googleReviewUrl,
    products,
    categories,
    storeReviews,
    googleReviews,
    syncStatus,
    syncError,
    syncLiveCatalog,
    updateStoreConnection,
    cart: state.cart,
    cartDetailed,
    cartCount,
    cartSubtotal,
    cartRequiresRx,
    wishlist: state.wishlist,
    orders: state.orders,
    batches: state.batches,
    prescriptions: state.prescriptions,
    auditLogs: state.auditLogs,
    consultations: state.consultations,
    theme: state.theme,
    language: state.language,
    user: state.user,
    toast,
    showToast,
    addToCart,
    updateCartQty,
    removeFromCart,
    clearCart,
    toggleWishlist,
    placeOrder,
    reviewPrescription,
    toggleBatchRecall,
    addBatch,
    updateTheme,
    resetTheme,
    setLanguage,
    loginCustomer,
    logoutCustomer,
    addConsultation,
  };
}

export type NeoLifeStore = ReturnType<typeof useNeoLifeStore>;
