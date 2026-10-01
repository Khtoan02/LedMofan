import { defineMorphIcon, MorphIconElement } from 'morphicons/element';
import { createMorph } from 'morphicons/dom';
import {
  Menu,
  X,
  Search,
  Phone,
  PhoneCall,
  ChevronDown,
  ChevronUp,
  ChevronRight,
  ChevronLeft,
  ArrowRight,
  ArrowUpRight,
  Check,
  CheckCircle,
  Shield,
  ShieldCheck,
  Monitor,
  Tv,
  LayoutGrid,
  Sparkles,
  Zap,
  Users,
  Heart,
  Newspaper,
  Archive,
  Package,
  Calendar,
  Info,
  Copy,
  Clock,
  Sun,
  Moon,
  SlidersHorizontal,
  ExternalLink
} from 'lucide';

// Curated icon registry mapping icon names (kebab-case & camelCase) to Lucide icon node definitions
export const iconRegistry = {
  menu: Menu,
  x: X,
  close: X,
  search: Search,
  phone: Phone,
  'phone-call': PhoneCall,
  phoneCall: PhoneCall,
  'chevron-down': ChevronDown,
  chevronDown: ChevronDown,
  'chevron-up': ChevronUp,
  chevronUp: ChevronUp,
  'chevron-right': ChevronRight,
  chevronRight: ChevronRight,
  'chevron-left': ChevronLeft,
  chevronLeft: ChevronLeft,
  'arrow-right': ArrowRight,
  arrowRight: ArrowRight,
  'arrow-up-right': ArrowUpRight,
  arrowUpRight: ArrowUpRight,
  check: Check,
  'check-circle': CheckCircle,
  checkCircle: CheckCircle,
  shield: Shield,
  'shield-check': ShieldCheck,
  shieldCheck: ShieldCheck,
  monitor: Monitor,
  tv: Tv,
  grid: LayoutGrid,
  'layout-grid': LayoutGrid,
  sparkles: Sparkles,
  zap: Zap,
  lightning: Zap,
  users: Users,
  heart: Heart,
  newspaper: Newspaper,
  archive: Archive,
  package: Package,
  calendar: Calendar,
  info: Info,
  copy: Copy,
  clock: Clock,
  sun: Sun,
  moon: Moon,
  sliders: SlidersHorizontal,
  'external-link': ExternalLink
};

/**
 * Resolves an icon input:
 * If it's a name in iconRegistry, returns the Lucide IconNode.
 * Otherwise returns the input string (which can be an SVG path `d` string).
 */
export function resolveIcon(icon) {
  if (typeof icon === 'string' && iconRegistry[icon]) {
    return iconRegistry[icon];
  }
  return icon;
}

// Enhance the Custom Element to automatically resolve named icons from the registry
class SmartMorphIconElement extends MorphIconElement {
  static get observedAttributes() {
    return [...MorphIconElement.observedAttributes];
  }

  attributeChangedCallback(name, oldValue, newValue) {
    if (name === 'icon' && typeof newValue === 'string' && iconRegistry[newValue]) {
      this.icon = iconRegistry[newValue];
      return;
    }
    if (name === 'from' && typeof newValue === 'string' && iconRegistry[newValue]) {
      this.from = iconRegistry[newValue];
      return;
    }
    if (name === 'to' && typeof newValue === 'string' && iconRegistry[newValue]) {
      this.to = iconRegistry[newValue];
      return;
    }
    super.attributeChangedCallback?.(name, oldValue, newValue);
  }

  connectedCallback() {
    const iconAttr = this.getAttribute('icon');
    if (iconAttr && iconRegistry[iconAttr] && !this.icon) {
      this.icon = iconRegistry[iconAttr];
    }
    super.connectedCallback?.();
  }
}

// Register the custom element <morph-icon>
export function initMorphicons() {
  if (typeof customElements !== 'undefined' && !customElements.get('morph-icon')) {
    customElements.define('morph-icon', SmartMorphIconElement);
  }
}

// Initialize immediately in browser environments
if (typeof window !== 'undefined') {
  initMorphicons();
  window.Morphicons = {
    defineMorphIcon,
    createMorph,
    icons: iconRegistry,
    resolveIcon
  };
}
