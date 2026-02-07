#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <sys/shm.h>        /* shmat(), IPC_RMID        */
#include <errno.h>          /* errno, ECHILD            */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <unistd.h>
#include <stdbool.h>

#define N 10 


int max(int array[],int index)
{
	int max = 0 ;
	
	for(int i = 0 ; i < index ; i++)
	{
		if(max < array[i])
		{
			max = array[i] ;
		}
	}
	
	return max ;
}

bool comp(int i, int j,int number[])
{
	if( number[i] > number[j])
	{
		return true ;
	}
	else if(number[i] == number[j])
	{
		if(i > j )
		{
			return true ;
		}
		else
		{
			return false ;
		}
	}
	else
	{
		return false ;
	}
}

int main()
{
	pid_t pid[N];
	int i, child_status, shmid[N], shmid1[N], shmid2[N], *number[N], *SA[N], *choosing[N] ;
	key_t shmkey[N], shmkey1[N], shmkey2[N] ;
	bool help = true ;	

	for( i = 0 ; i < N ; i++)
	{
		shmkey[i] = ftok("/dev/null" ,5+i) ;
		shmid[i] = shmget (shmkey[i], sizeof (int), 0777 | IPC_CREAT) ;
		shmkey1[i] = ftok("/dev/null",50+i) ;
		shmid1[i] = shmget (shmkey1[i], sizeof (int), 0777 | IPC_CREAT) ;
		shmkey2[i] = ftok("/dev/null",100+i) ;
		shmid2[i] = shmget (shmkey2[i], sizeof (int), 0777 | IPC_CREAT) ;
		
		if (shmid[i] < 0 || shmid1[i] < 0 || shmid2[i] < 0 )                           
    	{
        	perror ("shmget\n");
        	exit (1);
    	}
	}
	
	  
	for(i = 0 ; i < N ; i++)
	{
		number[i] = (int *) shmat(shmid[i], 0, 0) ;
		*number[i] = 0 ;
		choosing[i] = (int *) shmat(shmid1[i], 0, 0) ;
		*choosing[i] = 0 ;
		SA[i] = (int *) shmat(shmid2[i], 0, 0) ;
		*SA[i] = 0 ;
	}
	
	
	for (i = 0; i < N; i++)
	{
		pid[i] = fork();
		
		if (pid[i] == 0)
		{
			break ;
		}
		else if(pid[i] < 0 )
		{
			printf("\nfork failed") ;
		}

	}
	
	system("clear") ;
	
	for( i = 0 ; i < N ; i++)
	{
		if(pid[i] == 0 )
		{
			*choosing[i] = 1 ;
			*number[i] = max(*number, N) + 1 ;
			*choosing[i] = 0 ;
			for(int j = 0 ; j < N ; j++)
			{
				while (*choosing[j] == 1)
				{
					//do noop ;
				}
				
				while(*number[j] != 0 && comp(i, j, *number))
				{
					//do noop ;
				}
			}
			
			//CRITICAL SECTION
			for(int x = 0 ; x < N ; x++)
			{
				*SA[x] += i ;
			}			


			*number[i] = 0 ;

			printf("Iam Child %d and each value of SA[1...N] is  : %d\n", i, *SA[i]) ;			
			exit(0) ;
		}
		else
		{
			waitpid(pid[i], &child_status, 0);
			sleep(5) ;
			if(WIFEXITED(child_status) )
			{
				shmdt(*number[i]) ;
				shmctl(shmid[i] , IPC_RMID, 0) ;
				shmdt(*choosing[i]) ;
				shmctl(shmid1[i] , IPC_RMID, 0) ;
				shmdt(*SA[i]) ;
				shmctl(shmid2[i] , IPC_RMID, 0) ;
			}
			
		}
	}
	return 0 ;
}

