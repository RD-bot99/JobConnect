import { useId } from 'react'

export default function Aurora() {
    const id = useId()
    return (
        <svg className="aurora" viewBox="0 0 800 520" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <linearGradient id={id} x2="95%" y2="35%">
                    <stop stopColor="#06b6d4" />
                    <stop offset=".3" stopColor="#95eaff" />
                    <stop offset=".46" stopColor="#4f46e5" />
                    <stop offset=".74" stopColor="#d946ef" />
                    <stop offset="1" stopColor="#b6fbff" />
                </linearGradient>
            </defs>
            <g fill="none" stroke={`url(#${id})`}>
                {Array.from({ length: 54 }, (_, i) => (
                    <path
                        key={i}
                        strokeWidth={i % 6 ? 2 : 0.8}
                        opacity={0.4 + Math.sin(i * 0.4) * 0.32}
                        d={`M -40 ${512 + i} C 250 ${560 - i * 5} ${630 - i * 5} -90 ${650 - i * 2} ${92 + i}
                            S ${150 + i * 6} ${540 - i * 4} ${405 + i} ${409 - i * 1.4} Q 650 ${395 - i * 4} 860 ${90 + i * 3}`}
                    />
                ))}
            </g>
        </svg>
    )
}
