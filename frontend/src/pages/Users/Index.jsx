import Workspace, { roles } from '../../components/Workspace'
import { Filters, Pager } from '../../components/Records'
import { SearchBar } from '../../components/Forms'
import { UserRows } from '../../components/Management'

export default function Users({ users, counts, activeRole, search }) {
    return (
        <Workspace caption="Administration" title="Utilisateurs">
            <SearchBar search={search} name="role" value={activeRole} placeholder="Nom ou adresse e-mail" />
            <Filters counts={counts} labels={roles} name="role" active={activeRole} search={search} />
            <UserRows users={users.data} manage />
            <Pager page={users} />
        </Workspace>
    )
}
