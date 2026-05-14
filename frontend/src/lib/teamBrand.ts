import arsenalLogo from '../assets/team-logos/arsenal.svg'
import chelseaLogo from '../assets/team-logos/chelsea.svg'
import fallbackLogo from '../assets/team-logos/fallback.svg'
import liverpoolLogo from '../assets/team-logos/liverpool.svg'
import manchesterCityLogo from '../assets/team-logos/manchester-city.svg'

export interface TeamBrand {
  logo: string
  accent: string
  glow: string
  scale?: number
  offsetY?: string
}

const TEAM_BRANDS: Record<string, TeamBrand> = {
  arsenal: {
    logo: arsenalLogo,
    accent: '#e8c46a',
    glow: 'rgba(198, 27, 42, 0.28)',
    scale: 0.88,
    offsetY: '1px',
  },
  chelsea: {
    logo: chelseaLogo,
    accent: '#8fb1ff',
    glow: 'rgba(18, 88, 200, 0.28)',
  },
  liverpool: {
    logo: liverpoolLogo,
    accent: '#66d9c4',
    glow: 'rgba(200, 20, 43, 0.3)',
    scale: 0.8,
    offsetY: '2px',
  },
  'manchester city': {
    logo: manchesterCityLogo,
    accent: '#8fd8ff',
    glow: 'rgba(106, 175, 216, 0.28)',
  },
}

const FALLBACK_BRAND: TeamBrand = {
  logo: fallbackLogo,
  accent: '#b8c6d3',
  glow: 'rgba(139, 160, 179, 0.24)',
  scale: 0.92,
  offsetY: '0px',
}

const normalizeTeamName = (teamName: string) => teamName.trim().toLowerCase()

export const getTeamBrand = (teamName: string): TeamBrand =>
  TEAM_BRANDS[normalizeTeamName(teamName)] ?? FALLBACK_BRAND
