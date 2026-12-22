import Workspace from '../../components/Workspace'
import { Filters, Pager } from '../../components/Records'
import { ApplicationRows } from '../../components/Management'

export default function Applications({ applications, counts, activeStatus, auth }) {
    return (
        <Workspace title={auth.user.role === 'candidate' ? 'Mes candidatures' : 'Candidatures reçues'}>
            <Filters counts={counts} active={activeStatus} />
            <ApplicationRows applications={applications.data} />
            <Pager page={applications} />
        </Workspace>
    )
}
